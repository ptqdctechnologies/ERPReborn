<div class="card-body">
    <div class="row py-3" style="gap: 2rem;">
        <div class="col-2">
            <div class="row">
                <div class="col-4">
                    <label class="p-0 text-bold">Type</label>
                </div>
                <div class="col">
                    <select type="text" class="form-control" id="stockOpnameType" onchange="selectType(this)" <?= isset($stockOpnameRefID) ? "readonly" : "" ?> style="border-radius:0;">
                        <option disabled selected value="Select a Type">Select a Type</option>
                        <option value="ALL" <?= isset($stockOpnameRefID) && $stockOpnameType == "ALL" ? "selected" : "" ?>>All</option>
                        <option value="WAREHOUSE" <?= isset($stockOpnameRefID) && $stockOpnameType == "WAREHOUSE" ? "selected" : "" ?>>Warehouse</option>
                    </select>
                </div>
            </div>
        </div>
        <div id="containerWarehouseName" class="col-3" style="display: <?= isset($stockOpnameRefID) && $stockOpnameType == "WAREHOUSE" ? "block" : "none" ?>;">
            <div class="row">
                <div class="col-4">
                    <label class="p-0 text-bold">Warehouse Name</label>
                </div>
                <div class="col-6 d-flex">
                    <div>
                        <span id="warehouseListModalTrigger" data-toggle="modal"
                            data-target="#warehouseListModal"
                            class="input-group-text form-control"
                            style="border-radius:0;cursor:pointer;">
                            <i class="fas fa-gift"></i>
                        </span>
                    </div>
                    <div style="flex: auto;">
                        <input type="text" id="warehouse_name" class="form-control" value="<?= isset($stockOpnameRefID) ? $stockOpnameType == "WAREHOUSE" ? $warehouse['name'] : "" : "" ?>" 
                            style="border-radius:0;background-color:<?= isset($stockOpnameRefID) ? $stockOpnameType == "WAREHOUSE" ? "#e9ecef" : "white" : "white" ?>;" readonly />
                        <input type="hidden" id="warehouse_id" name="warehouse_id"
                            class="form-control" value="<?= isset($stockOpnameRefID) ? $stockOpnameType == "WAREHOUSE" ? $warehouse['id'] : "" : "" ?>"
                            style="border-radius:0;background-color:white;" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>