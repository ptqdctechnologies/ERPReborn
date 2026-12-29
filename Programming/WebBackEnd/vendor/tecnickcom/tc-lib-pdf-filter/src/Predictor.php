<?php

declare(strict_types=1);

/**
 * Predictor.php
 *
 * @category  Library
 * @package   PdfFilter
 * @author    Nicola Asuni <info@tecnick.com>
 * @copyright 2011-2026 Nicola Asuni - Tecnick.com LTD
 * @license   https://www.gnu.org/copyleft/lesser.html GNU-LGPL v3 (see LICENSE)
 * @link      https://github.com/tecnickcom/tc-lib-pdf-filter
 *
 * This file is part of tc-lib-pdf-filter software library.
 */

namespace Com\Tecnick\Pdf\Filter;

use Com\Tecnick\Pdf\Filter\Exception as PPException;

/**
 * Com\Tecnick\Pdf\Filter\Predictor
 *
 * Reverses the predictor applied before LZW or Flate compression
 * (PDF 32000-1:2008 Table 8).
 *
 * Predictor 1 (default) leaves the data unchanged, 2 is the TIFF horizontal
 * differencing predictor, and 10 to 15 are the PNG predictors of RFC 2083,
 * where each row is prefixed by the tag of the algorithm used to encode it.
 *
 * @category  Library
 * @package   PdfFilter
 * @author    Nicola Asuni <info@tecnick.com>
 * @copyright 2011-2026 Nicola Asuni - Tecnick.com LTD
 * @license   https://www.gnu.org/copyleft/lesser.html GNU-LGPL v3 (see LICENSE)
 * @link      https://github.com/tecnickcom/tc-lib-pdf-filter
 */
class Predictor
{
    /**
     * @var int Largest accepted Colors value.
     */
    private const int MAX_COLORS = 0xFFFF;

    /**
     * @var int Largest accepted Columns value.
     */
    private const int MAX_COLUMNS = 0x7FFF_FFFF;

    /**
     * @var int Smallest number of bytes of a row unpacked at a time.
     */
    private const int SEGMENT = 8192;

    /**
     * Reverse the predictor described by the DecodeParms.
     *
     * @param string               $data   Decompressed data.
     * @param array<string, mixed> $params DecodeParms dictionary.
     *   - 'Predictor' (int): 1 = none (default), 2 = TIFF, 10 to 15 = PNG.
     *   - 'Colors' (int): colour components per sample, 1 to 65535 (default 1).
     *   - 'BitsPerComponent' (int): bits per component: 1, 2, 4, 8 or 16 (default 8).
     *   - 'Columns' (int): samples per row, 1 to 2147483647 (default 1).
     *
     * @return string Data with the prediction removed.
     *
     * @throws PPException
     */
    public function apply(string $data, array $params = []): string
    {
        $predictor = (int) ($params['Predictor'] ?? 1);
        if ($predictor <= 1) {
            return $data;
        }

        // PDF 32000-1:2008 Table 8 defines 1, 2 and 10 to 15; anything else is malformed
        if ($predictor !== 2 && ($predictor < 10 || $predictor > 15)) {
            throw new PPException('unsupported Predictor: ' . $predictor);
        }

        // validated before the empty-data shortcut, so malformed parameters are
        // reported whatever the length of the stream
        [$bpp, $rowlen] = $this->rowGeometry($params);

        if ($data === '') {
            return '';
        }

        if ($predictor === 2) {
            $bpc = (int) ($params['BitsPerComponent'] ?? 8);
            $colors = \max(1, (int) ($params['Colors'] ?? 1));

            return $this->tiffPredictor($data, $bpc, $colors, $rowlen);
        }

        return $this->pngPredictor($data, $bpp, $rowlen);
    }

    /**
     * Bytes per pixel (the prediction stride) and bytes per row.
     *
     * BitsPerComponent, Colors and Columns are bounded before being multiplied,
     * so the product stays inside PHP_INT_MAX.
     *
     * @param array<string, mixed> $params DecodeParms dictionary.
     *
     * @return array{int, int} Bytes per pixel and bytes per row.
     *
     * @throws PPException
     */
    private function rowGeometry(array $params): array
    {
        $bpc = (int) ($params['BitsPerComponent'] ?? 8);
        if (!\in_array($bpc, [1, 2, 4, 8, 16], true)) {
            throw new PPException('unsupported BitsPerComponent: ' . $bpc);
        }

        $colors = \max(1, (int) ($params['Colors'] ?? 1));
        if ($colors > self::MAX_COLORS) {
            throw new PPException('unsupported Colors: ' . $colors);
        }

        $columns = \max(1, (int) ($params['Columns'] ?? 1));
        if ($columns > self::MAX_COLUMNS) {
            throw new PPException('unsupported Columns: ' . $columns);
        }

        return [
            \max(1, \intdiv(($colors * $bpc) + 7, 8)),
            \max(1, \intdiv(($colors * $bpc * $columns) + 7, 8)),
        ];
    }

    /**
     * Reverse the TIFF horizontal differencing predictor (Predictor 2).
     *
     * @param string $data   Predicted data.
     * @param int    $bpc    Bits per component.
     * @param int    $colors Colour components per sample.
     * @param int    $rowlen Bytes per row.
     *
     * @return string Data with the prediction removed.
     *
     * @throws PPException
     */
    private function tiffPredictor(string $data, int $bpc, int $colors, int $rowlen): string
    {
        if ($bpc !== 8 && $bpc !== 16) {
            // sub-byte components would need bit-level differencing
            throw new PPException('TIFF Predictor 2 requires BitsPerComponent 8 or 16');
        }

        // bytes to the left neighbour of a component
        $stride = $colors * \intdiv($bpc, 8);
        $segment = $this->segmentLength($stride);
        $length = \strlen($data);
        $out = '';
        for ($start = 0; $start < $length; $start += $rowlen) {
            $end = \min($start + $rowlen, $length);
            for ($pos = $start; $pos < $end; $pos += $segment) {
                $left = $pos === $start ? '' : \substr($out, -$stride);
                $row = $left . \substr($data, $pos, \min($segment, $end - $pos));
                $row = $bpc === 8 ? $this->tiffRowEightBit($row, $colors) : $this->tiffRowSixteenBit($row, $colors);
                $out .= $left === '' ? $row : \substr($row, $stride);
            }
        }

        return $out;
    }

    /**
     * Number of bytes of a row to unpack at a time: a multiple of the prediction stride.
     *
     * @param int $stride Bytes to the left neighbour.
     */
    private function segmentLength(int $stride): int
    {
        return $stride * \max(1, \intdiv(self::SEGMENT, \max(1, $stride)));
    }

    /**
     * Reverse horizontal differencing over a row segment of 8-bit components.
     *
     * @param string $row    Decoded sample to the left, if any, followed by the predicted segment.
     * @param int    $colors Colour components per sample.
     *
     * @return string Segment with the prediction removed, including the sample to the left, if any.
     */
    private function tiffRowEightBit(string $row, int $colors): string
    {
        /** @var array<int, int> $bytes */
        $bytes = \array_values((array) \unpack('C*', $row));
        $count = \count($bytes);
        for ($i = $colors; $i < $count; ++$i) {
            $bytes[$i] = (($bytes[$i] ?? 0) + ($bytes[$i - $colors] ?? 0)) & 0xFF;
        }

        return \pack('C*', ...$bytes);
    }

    /**
     * Reverse horizontal differencing over a row segment of 16-bit components.
     *
     * @param string $row    Decoded sample to the left, if any, followed by the predicted segment.
     * @param int    $colors Colour components per sample.
     *
     * @return string Segment with the prediction removed, including the sample to the left, if any.
     */
    private function tiffRowSixteenBit(string $row, int $colors): string
    {
        // a trailing odd byte cannot hold a component: leave it untouched
        $tail = (\strlen($row) % 2) === 0 ? '' : \substr($row, -1);
        if ($tail !== '') {
            $row = \substr($row, 0, -1);
        }

        /** @var array<int, int> $words */
        $words = \array_values((array) \unpack('n*', $row));
        $count = \count($words);
        for ($i = $colors; $i < $count; ++$i) {
            $words[$i] = (($words[$i] ?? 0) + ($words[$i - $colors] ?? 0)) & 0xFFFF;
        }

        return \pack('n*', ...$words) . $tail;
    }

    /**
     * Reverse the PNG predictors (RFC 2083), one algorithm tag per row.
     *
     * @param string $data   Predicted data, each row prefixed by its tag byte.
     * @param int    $bpp    Bytes per pixel (prediction stride).
     * @param int    $rowlen Bytes per row, excluding the tag byte.
     *
     * @return string Data with the prediction removed.
     *
     * @throws PPException
     */
    private function pngPredictor(string $data, int $bpp, int $rowlen): string
    {
        if ($rowlen <= self::SEGMENT) {
            return $this->pngShortRows($data, $bpp, $rowlen);
        }

        $length = \strlen($data);
        $out = '';
        for ($pos = 0; $pos < $length; $pos += 1 + $rowlen) {
            if (($pos + 1 + $rowlen) > $length) {
                throw new PPException('invalid code: truncated predictor row');
            }

            $this->pngRow($data, $pos, $out, $bpp, $rowlen);
        }

        return $out;
    }

    /**
     * Reverse the PNG predictors over rows that fit in one segment.
     *
     * Each row is preceded by $bpp bytes set to 0, as is the row above the first one.
     *
     * @param string $data   Predicted data, each row prefixed by its tag byte.
     * @param int    $bpp    Bytes per pixel (prediction stride).
     * @param int    $rowlen Bytes per row, excluding the tag byte.
     *
     * @return string Data with the prediction removed.
     *
     * @throws PPException
     */
    private function pngShortRows(string $data, int $bpp, int $rowlen): string
    {
        $length = \strlen($data);
        $margin = \str_repeat("\x00", \max(0, $bpp));
        $prev = \array_fill(0, \max(0, $bpp + $rowlen), 0);
        $out = '';
        for ($pos = 0; $pos < $length; $pos += 1 + $rowlen) {
            if (($pos + 1 + $rowlen) > $length) {
                throw new PPException('invalid code: truncated predictor row');
            }

            $row = $this->toBytes($margin . \substr($data, $pos + 1, $rowlen));
            $prev = $this->pngSegment(\ord($data[$pos] ?? ''), $row, $prev, $bpp);
            $out .= \substr(\pack('C*', ...$prev), $bpp);
        }

        return $out;
    }

    /**
     * Reverse one PNG-predicted row and append it to the output.
     *
     * The row is processed in segments, each preceded by the $bpp bytes to its left. The bytes
     * to the left of the row and above the first row are 0.
     *
     * @param string $data   Predicted data.
     * @param int    $pos    Offset of the tag byte (0 to 4) of the row.
     * @param string $out    Rows already decoded.
     * @param int    $bpp    Bytes per pixel (prediction stride).
     * @param int    $rowlen Bytes per row.
     *
     * @throws PPException
     */
    private function pngRow(string $data, int $pos, string &$out, int $bpp, int $rowlen): void
    {
        $tag = \ord($data[$pos] ?? '');
        ++$pos;
        if ($tag === 0) {
            $out .= \substr($data, $pos, $rowlen);
            return;
        }

        $segment = $this->segmentLength($bpp);
        $margin = \str_repeat("\x00", \max(0, $bpp));
        $above = \strlen($out) - $rowlen;
        for ($start = 0; $start < $rowlen; $start += $segment) {
            $count = \min($segment, $rowlen - $start);
            $left = $start === 0 ? $margin : \substr($out, -$bpp);
            $row = $this->toBytes($left . \substr($data, $pos + $start, $count));
            // the Sub filter does not use the row above
            $prev = $tag === 1 ? [] : $this->toBytes($this->bytesAbove($out, $above, $start, $bpp, $count));
            $row = $this->pngSegment($tag, $row, $prev, $bpp);
            $out .= \substr(\pack('C*', ...$row), $bpp);
        }
    }

    /**
     * Reverse the row filter identified by the tag over a row segment.
     *
     * @param int             $tag  Row algorithm tag (0 to 4).
     * @param array<int, int> $row  Left bytes followed by the predicted segment.
     * @param array<int, int> $prev Decoded bytes above $row.
     * @param int             $bpp  Bytes per pixel (prediction stride).
     *
     * @return array<int, int> Segment with the prediction removed, including the left bytes.
     *
     * @throws PPException
     */
    private function pngSegment(int $tag, array $row, array $prev, int $bpp): array
    {
        return match ($tag) {
            0 => $row,
            1 => $this->pngRowSub($row, $bpp),
            2 => $this->pngRowUp($row, $prev, $bpp),
            3 => $this->pngRowAverage($row, $prev, $bpp),
            4 => $this->pngRowPaeth($row, $prev, $bpp),
            default => throw new PPException('invalid code: unknown predictor row tag ' . $tag),
        };
    }

    /**
     * Return the decoded bytes above a row segment and above the $bpp bytes to its left.
     *
     * @param string $out   Rows already decoded.
     * @param int    $above Offset of the row above, negative for the first row.
     * @param int    $start Offset of the segment in the row.
     * @param int    $bpp   Bytes per pixel (prediction stride).
     * @param int    $count Bytes in the segment.
     */
    private function bytesAbove(string $out, int $above, int $start, int $bpp, int $count): string
    {
        if ($above < 0) {
            return \str_repeat("\x00", \max(0, $bpp + $count));
        }

        if ($start === 0) {
            return \str_repeat("\x00", \max(0, $bpp)) . \substr($out, $above, $count);
        }

        return \substr($out, $above + $start - $bpp, $bpp + $count);
    }

    /**
     * Convert a string to the list of its byte values.
     *
     * @param string $data Bytes.
     *
     * @return array<int, int> Byte values.
     */
    private function toBytes(string $data): array
    {
        /** @var array<int, int> */
        return \array_values((array) \unpack('C*', $data));
    }

    /**
     * Reverse row filter 1 (Sub): each byte was differenced against the one $bpp to its left.
     *
     * @param array<int, int> $row Left bytes followed by the predicted segment.
     * @param int             $bpp Bytes per pixel (prediction stride).
     *
     * @return array<int, int> Segment with the prediction removed, including the left bytes.
     */
    private function pngRowSub(array $row, int $bpp): array
    {
        $count = \count($row);
        for ($i = $bpp; $i < $count; ++$i) {
            $row[$i] = (($row[$i] ?? 0) + ($row[$i - $bpp] ?? 0)) & 0xFF;
        }

        return $row;
    }

    /**
     * Reverse row filter 2 (Up): each byte was differenced against the byte above it.
     *
     * @param array<int, int> $row  Left bytes followed by the predicted segment.
     * @param array<int, int> $prev Decoded bytes above $row.
     * @param int             $bpp  Bytes per pixel (prediction stride).
     *
     * @return array<int, int> Segment with the prediction removed, including the left bytes.
     */
    private function pngRowUp(array $row, array $prev, int $bpp): array
    {
        $count = \count($row);
        for ($i = $bpp; $i < $count; ++$i) {
            $row[$i] = (($row[$i] ?? 0) + ($prev[$i] ?? 0)) & 0xFF;
        }

        return $row;
    }

    /**
     * Reverse row filter 3 (Average): the predictor is floor((left + up) / 2).
     *
     * @param array<int, int> $row  Left bytes followed by the predicted segment.
     * @param array<int, int> $prev Decoded bytes above $row.
     * @param int             $bpp  Bytes per pixel (prediction stride).
     *
     * @return array<int, int> Segment with the prediction removed, including the left bytes.
     */
    private function pngRowAverage(array $row, array $prev, int $bpp): array
    {
        $count = \count($row);
        for ($i = $bpp; $i < $count; ++$i) {
            $row[$i] = (($row[$i] ?? 0) + ((($row[$i - $bpp] ?? 0) + ($prev[$i] ?? 0)) >> 1)) & 0xFF;
        }

        return $row;
    }

    /**
     * Reverse row filter 4 (Paeth): the neighbour closest to the linear estimate.
     *
     * @param array<int, int> $row  Left bytes followed by the predicted segment.
     * @param array<int, int> $prev Decoded bytes above $row.
     * @param int             $bpp  Bytes per pixel (prediction stride).
     *
     * @return array<int, int> Segment with the prediction removed, including the left bytes.
     */
    private function pngRowPaeth(array $row, array $prev, int $bpp): array
    {
        $count = \count($row);
        for ($i = $bpp; $i < $count; ++$i) {
            $predicted = $this->paeth($row[$i - $bpp] ?? 0, $prev[$i] ?? 0, $prev[$i - $bpp] ?? 0);
            $row[$i] = (($row[$i] ?? 0) + $predicted) & 0xFF;
        }

        return $row;
    }

    /**
     * Paeth predictor of RFC 2083: the neighbour closest to the linear estimate
     * left + up - upLeft.
     *
     * @param int $left   Byte to the left.
     * @param int $up     Byte above.
     * @param int $upLeft Byte above and to the left.
     */
    private function paeth(int $left, int $up, int $upLeft): int
    {
        $distLeft = \abs($up - $upLeft);
        $distUp = \abs($left - $upLeft);
        $distUpLeft = \abs($left + $up - $upLeft - $upLeft);

        if ($distLeft <= $distUp && $distLeft <= $distUpLeft) {
            return $left;
        }

        return $distUp <= $distUpLeft ? $up : $upLeft;
    }
}
