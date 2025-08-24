<script type="text/x-template" id="generic-display-area-tpl">

  <!-- When both empty - Start -->
  <span v-if="isEmptyMin && isEmptyMax">@lang('label.none')</span>
  <!-- When both empty - End -->

  <!-- Otherwise - Start -->
  <span v-else>

    <!-- Min area - Start -->
    <template v-if="!isEmptyMin">
        <span>@{{ minValue | numeral('0,0.[00]') }}㎡</span>
        <span>(@{{ minValue | toTsubo | numeral('0,0.[00]') }}<span style="font-size:80%">@lang('label.tsubo')</span>)</span>
    </template>
    <!-- Min area - End -->

    <!-- Show if min and max area availble -->
    <span v-if="!isEmptyMin && !isEmptyMax">~</span>

    <!-- Max area - Start -->
    <template v-if="!isEmptyMax">
        <span>@{{ maxValue | numeral('0,0.[00]') }}㎡</span>
        <span>(@{{ maxValue | toTsubo | numeral('0,0.[00]') }}<span style="font-size:80%">@lang('label.tsubo')</span>)</span>
    </template>
    <!-- Max area - End -->

  </span>
  <!-- Otherwise - End -->

</script>

<script> @minify
  (function( $, io, document, window, undefined ){
    Vue.component( 'DisplayArea', {

      // Template name
      template: '#generic-display-area-tpl',

      // Aavailable properties
      props: {
        min: { required: true, default: null },
        max: { required: true, default: null },
      },

      // Computed properties
      computed: {

        // Min and max value
        minValue: function(){ return Number( this.min )},
        maxValue: function(){ return Number( this.max )},

        // Empty flags
        isEmptyMin: function(){ return this.min === null },
        isEmptyMax: function(){ return this.max === null },

      },

    });
  }( jQuery, _, document, window ));
@endminify </script>
