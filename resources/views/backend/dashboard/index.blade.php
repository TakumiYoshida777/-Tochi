@extends('backend._base.content_tablelike')
@section('content')

    <!-- Customer activity logs - Start -->
    @relativeInclude('tables.activity-logs')
    <!-- Customer activity logs - End -->

    <!-- Customer search histories - Start -->
    @relativeInclude('tables.search-histories')
    <!-- Customer search histories - End -->

    <!-- Customer contact inquiries - Start -->
    {{-- [ADT 9thDec] Hide "Inquiry(contact-us)" list on backend. Dec 13 2021 --}}
    {{-- @relativeInclude('tables.contact-inquiries') --}}
    <!-- Customer contact inquiries - End -->

@endsection

@push('vue-scripts')

@include('backend.vue.components.button-toggle.import')

@include('vue.components.display-price.import')
@include('vue.components.display-area.import')
@include('vue.components.history-price-group.import')
@include('vue.components.history-land-group.import')

@include('vue.components.tablelike-scroller.import')

<script> @minify
    (function( $, io, document, window, undefined ){
        // ----------------------------------------------------------------------
        // Vue root component
        // ----------------------------------------------------------------------

        // ----------------------------------------------------------------------
        // Vue router
        // ----------------------------------------------------------------------
        router = {};
        // ----------------------------------------------------------------------

        // ----------------------------------------------------------------------
        // Vuex store - Centralized data
        // ----------------------------------------------------------------------
        store = {};
        // ----------------------------------------------------------------------

        // ----------------------------------------------------------------------
        // Vue mixin 
        // ----------------------------------------------------------------------
        mixin = {
            // ------------------------------------------------------------------
            // Reactive data
            // ------------------------------------------------------------------
            data: function(){
                return {
                    customerLogActivities : @json($customer_log_activites),
                    customerSearchHistories : @json($customer_search_histories),
                    customersContactUs : @json($customers_contact_us),
                }
            },
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            // On mounted hook
            // ------------------------------------------------------------------
            mounted: function(){
            },
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            // Computed properties
            // ------------------------------------------------------------------
            computed: {},
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            // Methods
            // ------------------------------------------------------------------
            methods: {
                // ------------------------------------------------------------------
                // function to change customerContactUs flag (star) value
                // ------------------------------------------------------------------
                starHandle: function(customerContactUs){
                    var message = '@lang('label.SUCCESS_UPDATE_MESSAGE')';
                    this.$toasted.show( message, {
                        type: 'success'
                    });
                },
                // ------------------------------------------------------------------
                // function to change customer flag value
                // object parameter can be either customerLogActivity, customerContactUs,
                // or customerSearchHistory
                // ------------------------------------------------------------------
                flagHandle: function (object) {
                    // ------------------------------------------------------------------
                    // initialize variables
                    // ------------------------------------------------------------------
                    customer_flag = object.customer.flag;
                    customer_id = object.customer.id;
                    // ------------------------------------------------------------------

                    // ------------------------------------------------------------------
                    // filter customer log activitites array 
                    // ------------------------------------------------------------------
                    var customerLogs = io.filter( this.customerLogActivities, function( history ){
                        var customerID = io.get( history, 'customer.id' );
                        return customer_id === customerID;
                    });
                    // ------------------------------------------------------------------

                    // ------------------------------------------------------------------
                    // each data filtered, update it's flag property
                    // ------------------------------------------------------------------
                    io.each( customerLogs, function( history ){
                        history.customer.flag = customer_flag;
                    });
                    // ------------------------------------------------------------------
                    
                    // ------------------------------------------------------------------
                    // filter customer search history array 
                    // ------------------------------------------------------------------
                    var customerSearchs = io.filter( this.customerSearchHistories, function( history ){
                        var customerID = io.get( history, 'customer.id' );
                        return customer_id === customerID;
                    });
                    // ------------------------------------------------------------------

                    // ------------------------------------------------------------------
                    // each data filtered, update it's flag property
                    // ------------------------------------------------------------------
                    io.each( customerSearchs, function( history ){
                        history.customer.flag = customer_flag;
                    });
                    // ------------------------------------------------------------------

                    // ------------------------------------------------------------------
                    // filter customer search history array 
                    // ------------------------------------------------------------------
                    var customerContacs = io.filter( this.customersContactUs, function( history ){
                        var customerID = io.get( history, 'customer.id' );
                        return customer_id === customerID;
                    });
                    // ------------------------------------------------------------------

                    // ------------------------------------------------------------------
                    // each data filtered, update it's flag property
                    // ------------------------------------------------------------------
                    io.each( customerContacs, function( history ){
                        history.customer.flag = customer_flag;
                    });
                    // ------------------------------------------------------------------

                    // ------------------------------------------------------------------
                    var message = '@lang('label.SUCCESS_UPDATE_MESSAGE')';
                    this.$toasted.show( message, {
                        type: 'success'
                    });
                    // ------------------------------------------------------------------
                },
            },
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            // Watchers
            // ------------------------------------------------------------------
            watch: {}
            // ------------------------------------------------------------------
        };
        // ----------------------------------------------------------------------

        // ----------------------------------------------------------------------
    }( jQuery, _, document, window ));
@endminify </script>
@endpush