<script type="text/x-template" id="tablelike-view-scroller-tpl">
  <div class="tablelike-container">
    <div class="tablelike-wrapper">
      <slot></slot>
    </div>
  </div>
</script>

<script> @minify
  (function( $, io, document, window, undefined ){

    // View Scroller component
    Vue.component( 'TablelikeScroller', {

      // The x-template
      template: '#tablelike-view-scroller-tpl',

      // Accepted properties
      props: {},

    });
  }( jQuery, _, document, window ));
@endminify </script>