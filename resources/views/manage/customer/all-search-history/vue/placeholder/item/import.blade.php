<script type="text/x-template" id="tablelike-placeholder-item-tpl">
    <div class="tablelike-item border-top border-right mt-3 mt-xl-0 glimmer">
        <div class="row mx-0">

            <!-- Date column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-250px col-xl-150px">
                <placeholder-column></placeholder-column>
            </div>
            <!-- Date column - End -->

            <!-- Customer name - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl-150px">
                <div class="border-top d-lg-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Customer name - End -->

            <!-- Flag button - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-200px col-xl-60px">
                <div class="border-top d-lg-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Flag button - End -->

            <!-- Column break - Columns below this will start a new row - Start -->
            <div class="col-12 d-xl-none"></div>
            <!-- Column break - Columns below this will start a new row - End -->

            <!-- Person in charge - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl-180px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Person in charge - End -->

            <!-- Column break - Columns below this will start a new row - Start -->
            <div class="col-12 d-xl-none"></div>
            <!-- Column break - Columns below this will start a new row - End -->

            <!-- Location - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-xl">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Location - End -->

            <!-- Price column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-6 col-xl">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Price column - End -->

            <!-- Land Area column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-6 col-xl-280px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Land Area column - End -->

        </div>
        <div class="border-bottom d-xl-none"></div>
    </div>
</script>

<script> @minify
    (function( $, io, document, window, undefined ){
        // ----------------------------------------------------------------------
        // Result placeholder
        // ----------------------------------------------------------------------
        Vue.component( 'PlaceholderItem', {
            // ------------------------------------------------------------------
            props: [ 'value', 'index' ],
            template: '#tablelike-placeholder-item-tpl',
            // ------------------------------------------------------------------
            data: function(){ return {}},
            // ------------------------------------------------------------------
        });
        // ----------------------------------------------------------------------
    }( jQuery, _, document, window ));
@endminify </script>

