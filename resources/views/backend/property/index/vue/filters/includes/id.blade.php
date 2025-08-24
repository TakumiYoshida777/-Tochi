<div class="row mt-2">
    <div class="col-3 d-flex align-items-center">@lang('label.property_id')</div>
    <div class="col-9">

        <div class="row mx-n2">
            <div class="px-2 col">
                <template>
                    <input type="number" v-model.number="filterId" class="form-control form-control-sm"
                        @keyup="applyFilter" />
                </template>
            </div>
        </div>
        <div class="mt-2" style="font-size:90%; color:#666;">※ 各種物件IDがすべて検索対象となります</div>

    </div>
</div>