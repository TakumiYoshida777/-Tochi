<script type="text/x-template" id="tablelike-result-item-tpl">
    <div class="tablelike-item border-top border-right mt-3 mt-xl-0">
        <div class="row mx-0">

            <div class="px-0 d-flex flex-column border-left col-12 col-lg-6 col-xl-150px">
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.search_date_time')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2">@{{ activity.ja.access_time }}</div>
                    </div>
                </div>
            </div>

            <div class="px-0 d-flex flex-column border-left col-12 col-lg-6 col-xl-90px">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.action_name')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2">@{{ activity.label }}</div>
                    </div>
                </div>
            </div>

            <div class="px-0 d-flex flex-column border-left col-12 col-lg-6 col-xl-90px">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.property_type')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2">@{{ propertyType }}</div>
                    </div>
                </div>
            </div>

            <div class="px-0 d-flex flex-column border-left col-12 col-lg-6 col-xl-90px">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.property_id')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2">
                            <a v-if="activity.property" :href="activity.property.url.view" target="_blank" rel="noopener noreferrer">@{{ propertyId }}</a>
                            <span v-else>@{{ propertyId }}</span>
                        </div>
                    </div>
                </div>
            </div>    

            <div class="px-0 d-flex flex-column border-left col-12 col-lg-6 col-xl">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.location')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2">@{{ propertyLocation }}</div>
                    </div>
                </div>
            </div>

            <div class="px-0 d-flex flex-column border-left col-12 col-lg-6 col-xl-120px">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.price')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2">
                            <display-price :min="minimumPrice" :max="maximumPrice"></display-price>
                        </div>
                    </div>
                </div>
            </div>            

            <div class="px-0 d-flex flex-column border-left col-12 col-lg-6 col-xl">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.land_area_flat')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2" v-if="activity.property">
                            <property-area-group :property="activity.property"></property-area-group>
                        </div>
                        <div class="py-2 px-2" v-else>
                            @lang('label.none')
                        </div>
                    </div>
                </div>
            </div>

            <!-- <div class="px-0 d-flex flex-column border-left col-12 col-lg-6 col-xl">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.building_condition')</div>
                    </div>
                    <div  v-if="propertyBuildingConditionDesc" class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2">@{{ propertyBuildingConditionDesc }} </div>
                    </div>
                    <div v-else class="py-2 px-2">-</div>
                </div>
            </div> -->
            
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-6 col-xl-180px">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.layout')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">                        
                        <div class="py-2 px-2">@{{ layout }} </div>
                    </div>
                </div>
            </div>

            <div class="px-0 d-flex flex-column border-left col-12 col-lg-6 col-xl-100px">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.age_of_building')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2"> @{{ ageOfBuilding }} </div>
                    </div>
                </div>
            </div>

            <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl-90px">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 my-auto flex-nowrap flex-grow-1">
                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.favorite')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="px-2 h-100 d-flex align-items-center justify-content-xl-center">
                            <span v-if="!this.activity.properties_id"> - </span>
                            <i v-else :class="favorite_property"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="border-bottom d-xl-none"></div>
    </div>
</script>

<script> @minify
    (function( $, io, document, window, undefined ){
        Vue.component( 'ResultItem', {
            props: [ 'value', 'index' ],
            template: '#tablelike-result-item-tpl',
            data: function(){
                var data = {};
                return data;
            },
            computed: {
                activity: function(){ return this.value },
                favorite_property: function() {
                    return this.activity.customer_favorite_property.length >= 1 ? 'fal fa-circle' : 'fal fa-times';
                },
                propertyId : function(){
                    return this.activity.properties_id ? this.activity.properties_id : '-'; 
                },
                propertyLocation : function(){
                    return this.activity.location ? this.activity.location : '-'; 
                },
                propertyBuildingConditionDesc : function(){
                    if (!this.activity.properties_id) {
                        return '-';
                    } else if(this.activity.building_conditions_desc) {
                        return this.activity.building_conditions_desc; 
                    } else {
                        '@lang('label.none')';
                    } 
                },
                propertyType : function() {
                    return io.get(this.activity.property, 'property_type.label', '-');
                },
                propertyTypeID: function() {
                    return io.get(this.activity, 'property_types_id');
                },
                layout : function() {
                    return io.get(this.activity.property, 'house_layout.label', '-');
                },
                ageOfBuilding: function(){
                    if (this.newHouse || this.secondHouse) {                        
                        return io.get(this.activity.property, 'ja.date_built', '-');
                    } else {
                        return '-'
                    }
                },
                minimumPrice() {
                    return io.get(this.activity.property, 'minimum_price' );
                },
                maximumPrice() {
                    return io.get(this.activity.property, 'maximum_price' );
                },
                justLand(){
                    return this.propertyTypeID == 1;
                },
                newHouse(){
                    return this.propertyTypeID == 2;
                },
                secondHouse(){
                    return this.propertyTypeID == 3;
                }
            },
            methods: {},
            watch: {}
        });
    }( jQuery, _, document, window ));
@endminify </script>

