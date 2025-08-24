<script type="text/x-template" id="tablelike-placeholder-item-tpl">
    <div class="tablelike-item border-top border-right mt-3 mt-xl-0 glimmer">
        <div class="row mx-0">

            <!-- Start button column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-220px col-xl-90px">
                <placeholder-column></placeholder-column>
            </div>
            <!-- Start button column - End -->

            <!-- Inquiry ID column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-220px col-xl-120px">
                <div class="border-top d-lg-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Inquiry ID column - End -->

            <!-- Inquiry Date column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl-150px">
                <div class="border-top d-lg-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Inquiry Date column - End -->

            <!-- Column break - Columns below this will start a new row - Start -->
            <div class="col-12 d-xl-none"></div>
            <!-- Column break - Columns below this will start a new row - End -->

            <!-- Status column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-220px col-xl-80px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Status column - End -->

            <!-- Customer name column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Customer name column - End -->

            <!-- Flag button column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-180px col-xl-60px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Flag button column - End -->

            <!-- Column break - Columns below this will start a new row - Start -->
            <div class="col-12 d-xl-none"></div>
            <!-- Column break - Columns below this will start a new row - End -->

            <!-- Company column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Company column - End -->

            <!-- Person in charge column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-250px col-xl-150px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Person in charge column - End -->

            <!-- Detail column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-180px col-xl-60px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Detail column - End -->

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

