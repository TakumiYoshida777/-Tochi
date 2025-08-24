<script type="text/x-template" id="page-filters-tpl">
    <div class="row mb-4">
        <div class="col-12">
            <div class="row mx-n3">
                <div class="px-3 col-auto fs-16">
                    <strong>@lang('label.table_filter')</strong>
                </div>
                <div class="px-3 col-auto d-flex align-items-center">
                    <a href="javascript:;" @click.prevent="resetFilter" id="resetFilter">@lang('label.reset_search_codition')</a>
                </div>
            </div>
        </div>

        <div class="col-md-6">@relativeInclude('includes.property_type')</div>
        <div class="col-md-6">@relativeInclude('includes.date')</div>
        <div class="col-md-6">@relativeInclude('includes.location')</div>
        <div class="col-md-6">@relativeInclude('includes.price')</div>
        <div class="col-md-6">@relativeInclude('includes.land')</div>
        <div class="col-md-6">@relativeInclude('includes.surface')</div>
        <div class="col-md-6 text-red mt-1"><p class="text-left">@{{ messageValidationLand ? messageValidationLand : '' }}</p></div>
        <div class="col-md-6 text-red mt-1"><p class="text-right">@{{ messageValidationSurface ? messageValidationSurface : '' }}</p></div>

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
                        datestart: null, datefinish: null,
                        location: '',
                        minprice: null, maxprice: null,
                        minland: null, maxland: null,
                        minSurface: null, maxSurface: null,
                        order: '', direction: null,
                        page: 1, perpage: 10,
                        msgLandArea: null, msgSurfaceArea: null,
                    },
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
            // On mounted hook
            // ------------------------------------------------------------------
            mounted: function(){},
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
                // Minimum ID filter model
                // --------------------------------------------------------------
                minimumID: {
                    get: function(){ return io.get( this.query, 'min_id' )},
                    set: function( value ){ this.navigate({ min_id: value, page: 1 })}
                },
                // --------------------------------------------------------------


                // --------------------------------------------------------------
                // Land filter model
                // --------------------------------------------------------------
                filterLand: {
                    get: function(){ return io.isUndefined( io.get( this.query, 'land' ))},
                    set: function( value ){

                        var router = this.$router;                  // The router
                        var query = io.assign({}, this.query );     // Clone the query

                        if( !value ) query.land = false;            // Add land = false when unchecked
                        else delete query.land;                     // Remove from the query when checked

                        // Property delete and set the filter
                        if( value ) Vue.delete( this.filter, 'land');
                        else Vue.set( this.filter, 'land', value );

                        // Push the new query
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

                        var router = this.$router;                  // The router
                        var query = io.assign({}, this.query );     // Clone the query

                        if( !value ) query.newHouse = false;        // Add land = false when unchecked
                        else delete query.newHouse;                 // Remove from the query when checked

                        // Property delete and set the filter
                        if( value ) Vue.delete( this.filter, 'newHouse');
                        else Vue.set( this.filter, 'newHouse', value );

                        // Push the new query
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
                        
                        var router = this.$router;                  // The router
                        var query = io.assign({}, this.query );     // Clone the query

                        if( !value ) query.secondHouse = false;     // Add land = false when unchecked
                        else delete query.secondHouse;              // Remove from the query when checked

                        // Property delete and set the filter
                        if( value ) Vue.delete( this.filter, 'secondHouse');
                        else Vue.set( this.filter, 'secondHouse', value );

                        // Push the new query
                        router.push({ name: 'index', query: query }).catch( function(e){});
                    }
                },
                // --------------------------------------------------------------


                // --------------------------------------------------------------
                // Minimum land area filter model
                // --------------------------------------------------------------
                filterLandAreaMin: {
                    get: function(){ return io.parseInt( io.get( this.filter, 'minland' ))},
                    set: function( value ){
                        if(value > 0){
                            this.filter.minland = value;
                        }else{
                            this.filter.minland = null;
                        }
                    }
                },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Maximum land area filter model
                // --------------------------------------------------------------
                filterLandAreaMax: {
                    get: function(){ return io.parseInt( io.get( this.filter, 'maxland' ))},
                    set: function( value ){
                        if(value > 0){
                            this.filter.maxland = value;
                        } else {
                            this.filter.maxland = null;
                        }
                    }
                },

                // --------------------------------------------------------------
                // --------------------------------------------------------------
                // Minimum surface area filter model
                // --------------------------------------------------------------
                filterSurfaceAreaMin: {
                    get: function(){ return io.parseInt( io.get( this.filter, 'minSurface' ))},
                    set: function( value ){
                        if(value>0){
                            this.filter.minSurface = value;
                        } else{
                            this.filter.minSurface = null;
                        }
                    }
                },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // Maximum surface area filter model
                // --------------------------------------------------------------
                filterSurfaceAreaMax: {
                    get: function(){ return io.parseInt( io.get( this.filter, 'maxSurface' ))},
                    set: function( value ){
                        if(value>0){
                            this.filter.maxSurface = value;
                        } else{
                            this.filter.maxSurface = null;
                        }
                    }
                },

                messageValidationSurface: function() {
                    return this.filter.msgSurfaceArea;
                },

                messageValidationLand: function() {
                    return this.filter.msgLandArea;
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
                // Reset filter
                // --------------------------------------------------------------
                resetFilter: function(){
                    this.filter = io.cloneDeep( this.defaultFilter );
                    this.$router.push({ name: 'index', query: {}}).catch( function(){});
                },
                // --------------------------------------------------------------

                // --------------------------------------------------------------
                // validate surface input
                // --------------------------------------------------------------
                validateSurface: function(value){
                    if(value > this.filter.maxSurface && this.filter.maxSurface > 0){
                        this.filter.msgSurfaceArea = 'Minimum Surface Area greater than Maximum Surface Area!';
                    } else if(value < this.filter.minSurface && this.filter.minSurface > 0) {
                        this.filter.msgSurfaceArea = 'Maximum Surface Area smaller than Minimum Surface Area!';
                    } else {
                        this.filter.msgSurfaceArea = '';
                    }
                },

                validateLand: function(value){
                    if(value > this.filter.maxland && this.filter.maxland > 0){
                        this.filter.msgLandArea = 'Minimum Land Area greater than Maximum Land Area!';
                    } else if(value < this.filter.minland && this.filter.minland > 0) {
                        this.filter.msgLandArea = 'Maximum Land Area smaller than Minimum Land Area!';
                    } else {
                        this.filter.msgLandArea = '';
                    }
                },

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
                    if(!this.messageValidationLand || !this.messageValidationSurface ){
                        this.navigate( filters );
                    }
                    console.log(filters);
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
                },
                filterLandAreaMin: function(value){
                    if(value > 0){
                        this.filter.minland = value;
                    } else {
                        this.filter.minland = null;
                    }
                    this.validateLand(value);
                },
                filterLandAreaMax: function(value){
                    if(value > 0){
                        this.filter.maxland = value;
                    } else {
                        this.filter.maxland = null;
                    }
                    this.validateLand(value);
                },

                filterSurfaceAreaMin: function(value){
                    if(value>0){
                        this.filter.minSurface = value;
                    } else {
                        this.filter.minSurface = null;
                    }
                    this.validateSurface(value);
                },
                filterSurfaceAreaMax: function(value){
                    if(value>0){
                        this.filter.maxSurface = value;
                    } else {
                        this.filter.maxSurface = null;
                    }
                    this.validateSurface(value);
                },
            }
            // ------------------------------------------------------------------
        });
        // ----------------------------------------------------------------------
    }( jQuery, _, document, window ));
@endminify </script>

