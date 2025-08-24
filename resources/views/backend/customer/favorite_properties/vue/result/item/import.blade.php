<script type="text/x-template" id="tablelike-result-item-tpl">
    <div class="tablelike-item border-top border-right mt-3 mt-xl-0">
        <div class="row mx-0">

            <!-- Date column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-md-6 col-lg-6 col-xl-150px">
                <div class="row h-100 mx-0 my-auto flex-nowrap flex-grow-1">
                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.registration_date_and_time')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">                        
                        <div class="py-2 px-2">@{{ favoriteProperty.ja.created_at }}</div>                        
                    </div>
                </div>
            </div>
            <!-- Date column - End -->

            <!-- Property Type column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-md-6 col-lg-6 col-xl-90px">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.property_type')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2"> @{{ propertyType }} </div>
                    </div>
                </div>
            </div>            
            <!-- Property Type column - End -->
            
            <!-- Property ID column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-md-6 col-lg col-xl-90px">
                <div class="border-top d-lg-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.property_id')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2">
                            <a v-if="favoriteProperty.property" target="_blank" :href="favoriteProperty.property.url.view">@{{ propertyId }}</a>
                            <span v-else>@{{ propertyId }}</span>   
                        </div>  
                    </div>
                </div>
            </div>            
            <!-- Property ID column - End -->       
            
            <!-- Location column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-md-6 col-lg-6 col-xl">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.location')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2">                            
                            <div v-if="favoriteProperty.property">
                                @{{ location }}
                            </div>
                            <div v-else>@{{ location }}</div>
                        </div>
                    </div>
                </div>
            </div>            
            <!-- Location column - End -->        
            
            <!-- Building column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-md-6 col-lg-6 col-xl">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.building_condition')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2">
                            <div v-if="favoriteProperty.property">                                
                                @{{ building_desc ? building_desc : '@lang('label.none')' }}
                            </div>
                            <div v-else>@{{ building_desc }}</div> 
                        </div>
                    </div>
                </div>
            </div>            
            <!-- Building column - End --> 

            <!-- Selling column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-md-6 col-lg-6 col-xl-120px">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.selling_price_man')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">

                        <!-- Selling price - Start -->
                        <div class="py-2 px-2">
                            <display-price :min="minimumPrice" :max="maximumPrice"></display-price>
                        </div>
                        <!-- Selling price - End -->

                    </div>
                </div>
            </div>            
            <!-- Selling column - End -->  

            <!-- Land Area column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-md-6 col-lg-6 col-xl">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.land_area_flat') (@lang('label.tsubo'))</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">

                        <!-- Property area group - Start -->
                        <div class="py-2 px-2">
                            <property-area-group :property="favoriteProperty.property"></property-area-group>
                        </div>
                        <!-- Property area group - End -->

                    </div>
                </div>
            </div>
            <!-- Land Area column - End -->
            <!-- Layout House - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-md-6 col-lg-6 col-xl">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.house_layout')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2" v-if="newHouse || secondHouse"> @{{houseLayout}} </div>
                    </div>
                </div>
            </div>
            <!-- Layout House - End -->
            <!-- Age Column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-md col-lg col-xl-150px">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.age_of_building')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2" v-if="newHouse || secondHouse"> @{{ageBuilding}} </div>
                    </div>
                </div>
            </div>
            <!-- Age Column - End -->
      
        </div>
        <div class="border-bottom d-xl-none"></div>
    </div>    
</script>

<script>
    @minify
        (function($, io, document, window, undefined) {
            // Result item        
            Vue.component('ResultItem', {
                props: ['value', 'index'],
                template: '#tablelike-result-item-tpl',
                data: function() {
                    var data = {};
                    return data;
                },
                computed: {
                    favoriteProperty: function() {
                        return this.value
                    },
                    propertyId: function() {
                        return this.favoriteProperty.property ? this.favoriteProperty.properties_id : 'ー';
                    },
                    location: function() {
                        return this.favoriteProperty.property ? this.favoriteProperty.property.location : '@lang('label.none')';
                    },                    
                    building_desc: function() {
                        return this.favoriteProperty.property ? this.favoriteProperty.property.building_conditions_desc : '@lang('label.none')';
                    },
                    propertyType() {
                        return io.get(this.favoriteProperty.property, 'property_type.label' );
                    },
                    propertyTypeID() {
                        return io.get(this.favoriteProperty, 'property.property_types_id' );
                    },
                    houseLayout() {
                        return io.get(this.favoriteProperty.property, 'house_layout.label' );
                    },
                    ageBuilding() {
                        return io.get(this.favoriteProperty.property, 'ja.date_built' );
                    },
                    minimumLandArea() {
                        return io.get(this.favoriteProperty.property, 'minimum_land_area' )
                    },
                    maximumLandArea() {
                        return io.get(this.favoriteProperty.property, 'maximum_land_area' )
                    },
                    minimumSurfaceArea() {
                        return io.get(this.favoriteProperty.property, 'house_surface_area_minimum' )
                    },
                    maximumSurfaceArea() {
                        return io.get(this.favoriteProperty.property, 'house_surface_area_maximum' )
                    },
                    minimumPrice() {
                        return io.get(this.favoriteProperty.property, 'minimum_price' )
                    },
                    maximumPrice() {
                        return io.get(this.favoriteProperty.property, 'maximum_price' )
                    },
                    justLand() {
                        return Number(this.propertyTypeID) == 1;
                    },
                    newHouse() {
                        return Number(this.propertyTypeID) == 2;
                    },
                    secondHouse() {
                        return Number(this.propertyTypeID) == 3;
                    }
                },
                methods: {},
                watch: {}
            });
        }(jQuery, _, document, window));
    @endminify

</script>
