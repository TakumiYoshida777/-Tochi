<script type="text/x-template" id="page-filters-tpl">
    <div class="row mb-4">
        <div class="col-12 mb-2">
            <div class="row mx-n3">
                <div class="px-3 col-auto fs-16">
                    <strong>@lang('label.table_filter')</strong>
                </div>
                <div class="px-3 col-auto d-flex align-items-center">
                    <a href="javascript:;" @click.prevent="resetFilter(true)">@lang('label.reset_search_codition')</a>
                </div>
            </div>
        </div>
        <div class="col-xl-6">@relativeInclude('includes.property_type')</div>
        <div class="col-xl-6"></div>
        <div class="col-md-6">@relativeInclude('includes.date')</div>
        <div class="col-md-6">@relativeInclude('includes.location')</div>
        <div class="col-md-6">@relativeInclude('includes.price')</div>
        <div class="col-md-6">@relativeInclude('includes.building_price')</div>
        <div class="col-md-6">@relativeInclude('includes.land')</div>
        <div class="col-md-6">@relativeInclude('includes.surface_area')</div>

         <!-- Separator - Start -->
        <div class="col-12"><hr class="mt-4 mb-3"/></div>
        <!-- Separator - End -->

        <!-- Order filter - Start -->
        <div class="col-md-6">
            <filter-order v-model.number="filter.order" :options="$store.state.preset.orders"
                :direction.sync="filter.direction" @change="applyFilter(true)">
            </filter-order>
        </div>
        <!-- Order filter - End -->

        <!-- Order direction filter - Start -->
        <div class="col-md-6">
            <filter-perpage v-model.number="filter.perpage" @change="applyFilter"></filter-perpage>
        </div>
        <!-- Order direction filter - End -->

    </div>
</script>

<script> @minify
    (function( $, io, document, window, undefined ){
        // ----------------------------------------------------------------------
        // Filters
        // ----------------------------------------------------------------------
        Vue.component( 'Filters', {
            // ------------------------------------------------------------------
            props: [],
            template: '#page-filters-tpl',
            // ------------------------------------------------------------------
            data: function(){
                // --------------------------------------------------------------
                var data = {
                    filter: {},
                    defaultFilter: {
                        datestart: null, datefinish: null, location: '',
                        minprice: null, maxprice: null, minland: null, maxland: null,
                        order: '', direction: null,
                        priceBuildingMin: null, priceBuildingMax: null,
                        surfaceAreaMin: null, surfaceAreaMax: null,
                        page: 1, perpage: 10
                    }
                };
                // --------------------------------------------------------------
                // --------------------------------------------------------------
                // Replicate the route query
                // --------------------------------------------------------------
                var query = this.$route.query;
                data.filter = io.assign({}, data.defaultFilter, query );
                // --------------------------------------------------------------
                // --------------------------------------------------------------
                return data;
                // --------------------------------------------------------------
            },
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            // On created hook
            // ------------------------------------------------------------------
            created: function(){},
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            // Computed properties
            // ------------------------------------------------------------------
            computed: {
                // --------------------------------------------------------------
                // Route query
                // --------------------------------------------------------------
                query: function(){ return this.$route.query },
                // --------------------------------------------------------------
                
                // --------------------------------------------------------------
                // Land filter model
                // --------------------------------------------------------------
                filterLand: {
                    get: function(){ return io.isUndefined( io.get( this.query, 'land' ))},
                    set: function( value ){
                        var router = this.$router;
                        var query = io.assign({}, this.query );
                        if( !value ) query.land = false;
                        else delete query.land;
                        if( value ) Vue.delete( this.filter, 'land');
                        else Vue.set( this.filter, 'land', value );
                        router.push({ name: 'index', query: query }).catch( function(e){});
                    }
                },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // New house filter model
                // --------------------------------------------------------------
                filterNewHouse: {
                    get: function(){ return io.isUndefined( io.get( this.query, 'newHouse' ))},
                    set: function( value ){
                        var router = this.$router;
                        var query = io.assign({}, this.query );
                        if( !value ) query.newHouse = false;
                        else delete query.newHouse;
                        if( value ) Vue.delete( this.filter, 'newHouse');
                        else Vue.set( this.filter, 'newHouse', value );
                        router.push({ name: 'index', query: query }).catch( function(e){});
                    }
                },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Second house filter model
                // --------------------------------------------------------------
                filterSecondHouse: {
                    get: function(){ return io.isUndefined( io.get( this.query, 'secondHouse' ))},
                    set: function( value ){                        
                        var router = this.$router;
                        var query = io.assign({}, this.query );
                        if( !value ) query.secondHouse = false;
                        else delete query.secondHouse;
                        if( value ) Vue.delete( this.filter, 'secondHouse');
                        else Vue.set( this.filter, 'secondHouse', value );
                        router.push({ name: 'index', query: query }).catch( function(e){});
                    }
                },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Minimum price of building filter model
                // --------------------------------------------------------------
                filterPriceMinBuilding: {
                    get: function(){ return io.parseInt( io.get( this.filter, 'priceBuildingMin' ))},
                    set: function( value ){ this.filter.priceBuildingMin = value }
                },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Maximum price of building filter model
                // --------------------------------------------------------------
                filterPriceMaxBuilding: {
                    get: function(){ return io.parseInt( io.get( this.filter, 'priceBuildingMax' ))},
                    set: function( value ){ this.filter.priceBuildingMax = value }
                },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Minimum surface area filter model
                // --------------------------------------------------------------
                filterSurfaceAreaMin: {
                    get: function(){ return io.parseInt( io.get( this.filter, 'surfaceAreaMin' ))},
                    set: function( value ){ this.filter.surfaceAreaMin = value }
                },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Maximum surface area filter model
                // --------------------------------------------------------------
                filterSurfaceAreaMax: {
                    get: function(){ return io.parseInt( io.get( this.filter, 'surfaceAreaMax' ))},
                    set: function( value ){ this.filter.surfaceAreaMax = value }
                },
                // --------------------------------------------------------------
            },
            // ------------------------------------------------------------------
    
            // ------------------------------------------------------------------
            // Call to action methods
            // ------------------------------------------------------------------
            methods: {
                // --------------------------------------------------------------
                // Navigate to a new route
                // --------------------------------------------------------------
                navigate: function( query ){
                    this.$router.push({ name: 'index', query: query }).catch( function(e){});
                },
                // --------------------------------------------------------------
                // --------------------------------------------------------------
                // Reset filter
                // --------------------------------------------------------------
                resetFilter: function( clear ){
                    this.filter = io.cloneDeep( this.defaultFilter );
                    if( clear ) this.$router.push({ name: 'index', query: {}}).catch( function(){});
                    else this.applyFilter();
                },
                // --------------------------------------------------------------
                // --------------------------------------------------------------
                // Apply the filter with throttling by 500ms
                // --------------------------------------------------------------
                applyFilter: io.throttle( function( resetPage ){
                    // ----------------------------------------------------------
                    // Pick only filters that is not null or not empty string
                    // ----------------------------------------------------------
                    var filters = io.pickBy( this.filter, function( filter ){
                        if( io.isString( filter )) return io.trim( filter ).length;
                        else return !io.isNull( filter );
                    });
                    // ----------------------------------------------------------

                    // ----------------------------------------------------------
                    // If filter needs to reset the page
                    // ----------------------------------------------------------
                    if( resetPage ) filters.page = 1;
                    // ----------------------------------------------------------

                    // ----------------------------------------------------------
                    this.navigate( filters );
                    // ----------------------------------------------------------
                }, 500 );
                // --------------------------------------------------------------
            },
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            // Wacthers
            // ------------------------------------------------------------------
            watch: {
                $route: function( to, from ){
                    // ----------------------------------------------------------
                    // Reset direction when order is not defined
                    // ----------------------------------------------------------
                    var order = io.get( to.query, 'order' );
                    if( !order ){
                        var query = io.cloneDeep( to.query );
                        delete( query.direction );
                        this.$router.push({  name: 'index', query: query }).catch( function(e){});
                    }
                    // ----------------------------------------------------------
                }
            }
            // ------------------------------------------------------------------
        });
        // ----------------------------------------------------------------------
    }( jQuery, _, document, window ));
@endminify </script>

