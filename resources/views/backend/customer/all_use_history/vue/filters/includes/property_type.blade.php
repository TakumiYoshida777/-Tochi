<div class="row mt-2">
    <div class="col-3 d-flex align-items-center">@lang('label.property_type')</div>
    <div class="col-9">
        <div class="row mx-n2">
            <div class="px-2 col-auto">
                <div class="icheck-cyan" v-for="name in [ 'property-type-is-land' ]">
                    <input type="checkbox" v-model="filterLand" :id="name" :name="name"
                        :true-value="true" :false-value="false" />
                    <label :for="name">@lang('label.land')</label>
                </div>
            </div>
            <div class="px-2 col-auto">
                <div class="icheck-cyan" v-for="name in [ 'property-type-is-newhouse' ]">
                    <input type="checkbox" v-model="filterNewHouse" :id="name" :name="name"
                        :true-value="true" :false-value="false" />
                    <label :for="name">@lang('label.newHouse')</label>
                </div>
            </div>
            <div class="px-2 col-auto">
                <div class="icheck-cyan" v-for="name in [ 'property-type-is-secondhouse' ]">
                    <input type="checkbox" v-model="filterSecondHouse" :id="name" :name="name"
                        :true-value="true" :false-value="false" />
                    <label :for="name">@lang('label.secondHouse')</label>
                </div>
            </div>
        </div>
    </div>
</div>
