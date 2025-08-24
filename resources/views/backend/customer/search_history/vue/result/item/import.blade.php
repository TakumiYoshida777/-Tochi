<script type="text/x-template" id="tablelike-result-item-tpl">
    <div class="tablelike-item border-top border-right mt-3 mt-xl-0">
        <div class="row mx-0">

            <!-- Date column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-280px col-xl-150px">
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-100px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.search_date_time')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2">@{{ dateCreatedAt }}</div>
                    </div>
                </div>
            </div>
            <!-- Date column - End -->

            <!-- PROPERTY TYPE COLUMN - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-280px col-xl-150px">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-100px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.property_type')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2">
                            <ul class="pl-0">
                                <li v-for="item in propertyTypes" :key="item.id">
                                    <span v-if="item.property_type">
                                        @{{ item.property_type.label }}
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- PROPERTY TYPE COLUMN - End -->

            <!-- Location column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-100px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.location')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2">@{{ location }}</div>
                    </div>
                </div>
            </div>
            <!-- Location column - End -->

            <!-- Column break - Columns below this will start a new row - Start -->
            <div class="col-12 d-xl-none"></div>
            <!-- Column break - Columns below this will start a new row - End -->

            <!-- Price column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-280px col-xl">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-100px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.price')</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2">
                            <history-price-group :history="history"></history-price-group>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Price column - End -->

            <!-- Land Area column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl-260px">
                <div class="border-top d-xl-none"></div>
                <div class="row mx-0 flex-nowrap flex-grow-1">
                    <div class="px-0 col-100px border-right d-xl-none bg-light">
                        <div class="py-2 px-2">@lang('label.land_area') (@lang('label.tsubo'))</div>
                    </div>
                    <div class="px-0 col col-xl-12 overflow-hidden">
                        <div class="py-2 px-2">
                            <history-land-group :history="history"></history-land-group>                          
                        </div>
                    </div>
                </div>
            </div>
            <!-- Land Area column - End -->

        </div>
        <div class="border-bottom d-xl-none"></div>
    </div>
</script>

<script> @minify
    (function( $, io, document, window, undefined ){
        // ----------------------------------------------------------------------
        // Result item
        // ----------------------------------------------------------------------
        Vue.component( 'ResultItem', {
            // ------------------------------------------------------------------
            props: [ 'value', 'index' ],
            template: '#tablelike-result-item-tpl',
            // ------------------------------------------------------------------
            data: function(){
                // --------------------------------------------------------------
                var data = {};
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                return data;
                // --------------------------------------------------------------
            },
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            // Computed properties
            // ------------------------------------------------------------------
            computed: {
                // --------------------------------------------------------------
                // Current history item
                // --------------------------------------------------------------
                history: function(){ return this.value },
                // --------------------------------------------------------------
                // --------------------------------------------------------------
                // PROPERTY TYPE
                // --------------------------------------------------------------
                propertyTypes: function(){ return io.get( this.history, 'property_types' )},
                // --------------------------------------------------------------
                minimumLandArea() {
                    return io.get(this.history, 'minimum_land_area' );
                },
                maximumLandArea() {
                    return io.get(this.history, 'maximum_land_area' );
                },
                minimumSurfaceArea() {
                    return io.get(this.history, 'house_surface_area_minimum' );
                },
                maximumSurfaceArea() {
                    return io.get(this.history, 'house_surface_area_maximum' );
                },
                minimumPrice() {
                    return io.get(this.history, 'minimum_price' );
                },
                maximumPrice() {
                    return io.get(this.history, 'maximum_price' );
                },
                minimumHousePrice() {
                    return io.get(this.history, 'house_price_minimum' );
                },
                maximumHousePrice() {
                    return io.get(this.history, 'house_price_maximum' );
                },
                location() {
                    return io.get(this.history, 'location' );
                },
                dateCreatedAt() {
                    return io.get(this.history, 'ja.created_at' );
                },
            },
            // ------------------------------------------------------------------
    
            // ------------------------------------------------------------------
            // Call to action methods
            // ------------------------------------------------------------------
            methods: {},
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            // Wacthers
            // ------------------------------------------------------------------
            watch: {}
            // ------------------------------------------------------------------
        });
        // ----------------------------------------------------------------------
    }( jQuery, _, document, window ));
@endminify </script>

