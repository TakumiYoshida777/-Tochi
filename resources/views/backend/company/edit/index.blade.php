@extends('backend._base.content_form')

@section('breadcrumbs')
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="{{route('dashboard')}}">@lang('label.dashboard')</a></li>
        <li class="breadcrumb-item"><a href="{{route('admin.company.list')}}">@lang('label.list_of_corp')</a></li>
        <li class="breadcrumb-item active">{{ $page_title }}</li>
    </ol>
@endsection

@section('top_buttons')
@endsection

@section('content')
    @component('backend._components.form_container', ["action" => $form_action, "page_type" => $page_type, "files" => false])

        @component('backend._components.input_text', ['name' => 'company_name', 'label' => __('label.company_name'), 'required' => 1, 'value' => $item->company_name]) @endcomponent
        @component('backend._components.input_select', ['name' => 'company_roles_id', 'options' => $item->company_role_options, 'label' => __('label.type'), 'required' => 1, 'value' => $item->company_roles_id, 'method' => 'isHomeMaker']) @endcomponent
        @component('backend._components.input_text', ['name' => 'address', 'label' => __('label.address'), 'required' => null, 'value' => $item->address]) @endcomponent
        @component('backend._components.input_text', ['name' => 'phone', 'label' => __('label.phone'), 'required' => null, 'value' => $item->phone]) @endcomponent
        <div v-if="homeMaker">
            @component('backend._components.input_text', ['name' => 'housemaker_code', 'label' => __('label.housemaker_code'), 'required' => null, 'value' => $item->housemaker_code]) @endcomponent
        </div>

        @if ($page_type == "edit")
            @if( $item->is_active == 1)
                @component('backend._components.input_radio', ['name' => 'is_active', 'options' => ['稼働', '停止'], 'label' => __('label.status'), 'required' => 0, 'is_bool_value_reverse' => 1, 'value' => 1]) @endcomponent
            @else
                @component('backend._components.input_radio', ['name' => 'is_active', 'options' => ['稼働', '停止'], 'label' => __('label.status'), 'required' => 0, 'is_bool_value_reverse' => 1, 'value' => 0]) @endcomponent
            @endif
        @endif

        @component('backend._components.input_buttons', ['page_type' => $page_type, 'create' => __('label.btn_create_company'), 'update' => __('label.btn_update_company')])@endcomponent
    @endcomponent
@endsection

@push('vue-scripts')
<script> @minify
    (function( $, io, document, window, undefined ){
        // console.log(router);
        store = {
            state: function(){
                var state = {
                };
                // console.log( state );
                return state;
            },
            // Updating state data will need to go through these mutations
            mutations: {

            }
        };
        // Vue mixin
        mixin = {
            // Reactive data
            data: function(){
                return {
                    home_maker_selected : null,
                    home_maker_id : 2,
                }
            },
            // On mounted hook
            mounted: function(){
                let id = document.getElementsByName('company_roles_id')[0].value;
                console.log("id", id);
                this.home_maker_selected = id;
            },
            // Computed properties
            computed: {
                homeMaker: function(){
                    if(this.home_maker_selected == this.home_maker_id){
                        return true;
                    } else {
                        return false;
                    }
                }
            },
            // Methods
            methods: {
                isHomeMaker: function(event){
                    this.home_maker_selected = event.target.value;
                }
            },
            // Watchers
            watch: {

            }
        };

    }( jQuery, _, document, window ));
@endminify </script>
@endpush

