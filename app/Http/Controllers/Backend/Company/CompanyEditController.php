<?php

namespace App\Http\Controllers\Backend\Company;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\CompanyRole;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class CompanyEditController extends Controller
{

    protected function validator(array $data, $type, $id)
    {
        $company = Company::find($id);
        $messages = [
          'required' => ':attribute この値は必須です。',
          'phone.regex'    => ':attribute 値の形式が正しくありません。',
          'housemaker_code.regex' => 'ハウスメーカーコードは英数字を入力してください。'
        ];

        return Validator::make($data, [
            'company_name'           => 'required|string|max:50',
            'phone'                  => 'nullable|regex:/^([0-9\s\-]*)$/|max:20|min:5',
            'company_roles_id'       => 'required',
            'housemaker_code'        => 'nullable|regex:/(^[a-zA-Z]+[a-zA-Z0-9\\-]*$)/u|unique:companies,housemaker_code,' . $company->id //ignore unique for current company edit
        ], $messages);
    }

    public function index($id)
    {
        $data['item']           = Company::with('company_roles')->where('companies.id', $id)->first();
        $data['item']->company_role_options = CompanyRole::pluck('label', 'id');

        $data['page_title']     = __('label.corporate_detail');
        $data['form_action']    = route('admin.company.edit.store', $id);
        $data['page_type']      = 'edit';
        //return $data;

        return view('backend.company.edit.index', $data);
    }

    public function store(Request $request, $id)
    {
        $data               = $request->all();
        if($request->company_roles_id == CompanyRole::ROLE_ADMIN){
            $data['housemaker_code'] = '';
        }
        $currentCompany     = Company::find($id);
        $this->validator($data, 'update', $id)->validate();
        $currentCompany->update($data);
        return redirect()->route('admin.company.edit', $id)->with('success', __('label.SUCCESS_UPDATE_MESSAGE'));
    }
}
