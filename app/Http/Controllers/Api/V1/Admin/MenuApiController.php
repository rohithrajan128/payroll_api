<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmpSeperationProcess;
use App\Models\FndUserRoles;
use App\Models\HrEmployee;
use App\Models\Menu;
use App\Models\Role;
use App\Models\RoleMenu;
use Auth;
use Illuminate\Http\Request;

class MenuApiController extends Controller
{
    /**
     * @function: to fetch menu details.
     *
     * @author: Suprith S
     *
     * @created-on: 3 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function index(Request $request)
    {
        try {
            $user_id = Auth::user()->emp_id;
            $org_id = HrEmployee::where('id', $user_id)->value('org_id');
            $site_id = HrEmployee::where('id', $user_id)->value('site_id');
            $menus = Menu::where('org_id', $org_id)
                ->where('site_id', $site_id)
                ->orWhereNull('org_id', 'site_id')
                ->orderBy('created_at', 'desc')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'menu' => $menus]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * @function: to store menu details.
     *
     * @author: Suprith S
     *
     * @created-on: 3 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function store(Request $request)
    {
        try {
            $user_id = Auth::user()->emp_id;
            $org_id = HrEmployee::where('id', $user_id)->value('org_id');
            $site_id = HrEmployee::where('id', $user_id)->value('site_id');
            if (Menu::where('title', $request->title)->count() > 0) {
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
            }
            $request['is_header'] = 0;
            $request['org_id'] = $org_id;
            $request['site_id'] = $site_id;

            $menu = Menu::create($request->all());
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'menu' => $menu]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * @function: to edit menu details.
     *
     * @author: Suprith S
     *
     * @created-on: 3 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function edit($slug)
    {
        try {
            $menu = Menu::where('slug', $slug)->firstOrFail();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'menu' => $menu]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * @function: to update menu details.
     *
     * @author: Suprith S
     *
     * @created-on: 3 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function update(Request $request, $id)
    {
        try {

            if (Menu::where('title', $request->title)->where('id', '!=', $id)->count() > 0) {
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
            }
            $menu = Menu::findOrFail($id);
            $menu->update($request->all());

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'menu' => $menu]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * @function: to delete menu details.
     *
     * @author: Suprith S
     *
     * @created-on: 3 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function destroy($id)
    {
        try
        {
            Menu::destroy($id);
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_delete')]);
        }
    }

    /**
     * @function: to fetch menu tree details.
     *
     * @author: Suprith S
     *
     * @created-on: 3 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function menutree(Request $request)
    {
        try {
            $exit_interview_menu_id = Menu::where('title', 'Exit Interview')->where('parent_id', 0)->value('id');
            $exit_interview_child_ids = Menu::where('parent_id', $exit_interview_menu_id)->where('parent_id', '!=', 0)->pluck('id');
            $emp_noc_menu_id = Menu::where('title', 'Exit Interview Form')->where('parent_id', $exit_interview_menu_id)->value('id');
            $manager_noc_menu_id = Menu::where('title', 'NOC')->where('parent_id', $exit_interview_menu_id)->value('id');
            $s_admin_menu_id = Menu::where('title', 'System Admin NOC')->where('parent_id', $exit_interview_menu_id)->value('id');

            $exit_interview_rolemenu = RoleMenu::where('menu_id', $exit_interview_menu_id)->first();
            $exit_interview_child_rolemenu = RoleMenu::whereIn('menu_id', $exit_interview_child_ids)->first();

            if ($exit_interview_rolemenu) {
                RoleMenu::where('menu_id', $exit_interview_menu_id)->delete();
            }
            if ($exit_interview_child_rolemenu) {
                RoleMenu::whereIn('menu_id', $exit_interview_child_ids)->delete();
            }

            $role_data = FndUserRoles::where('user_id', $request->emp_id)->pluck('role_id');

            $majorRole = Role::whereIn('id', $role_data)->value('id');

            $check_emp_noc = EmpSeperationProcess::where('emp_id', $request->emp_id)->where('exit_interview_for_emp_enable', 'Yes')->
                where('submit_emp_questions', '!=', 1)->first();

            $check_manager_noc = EmpSeperationProcess::where('primary_manager_id', $request->emp_id)->where('enable_noc_by_manager', 'Yes')->
                where('status', '!=', 'Approved')->first();

            $check_system_admin_noc = EmpSeperationProcess::where('system_admin_id', $request->emp_id)->
                where('submit_system_admin_questions',0)->first();

            if ($check_emp_noc) {
                RoleMenu::create([
                    'role_id' => $majorRole,
                    'menu_id' => $exit_interview_menu_id,
                    'status' => 1,
                ]);
                RoleMenu::create([
                    'role_id' => $majorRole,
                    'menu_id' => $emp_noc_menu_id,
                    'status' => 1,
                ]);
            }

            $check_parent_interview_role_exist = RoleMenu::where('menu_id', $exit_interview_menu_id)->first();

            if ($check_manager_noc) {
                if ($check_parent_interview_role_exist) {
                    RoleMenu::create([
                        'role_id' => $majorRole,
                        'menu_id' => $manager_noc_menu_id,
                        'status' => 1,
                    ]);
                } else {
                    RoleMenu::create([
                        'role_id' => $majorRole,
                        'menu_id' => $exit_interview_menu_id,
                        'status' => 1,
                    ]);
                    RoleMenu::create([
                        'role_id' => $majorRole,
                        'menu_id' => $manager_noc_menu_id,
                        'status' => 1,
                    ]);
                }

            }

            if ($check_system_admin_noc) {
                if ($check_parent_interview_role_exist) {
                    RoleMenu::create([
                        'role_id' => $majorRole,
                        'menu_id' => $s_admin_menu_id,
                        'status' => 1,
                    ]);
                } else {
                    RoleMenu::create([
                        'role_id' => $majorRole,
                        'menu_id' => $exit_interview_menu_id,
                        'status' => 1,
                    ]);
                    RoleMenu::create([
                        'role_id' => $majorRole,
                        'menu_id' => $s_admin_menu_id,
                        'status' => 1,
                    ]);
                }

            }

            $menu_ids = RoleMenu::whereIN('role_id', $role_data)->distinct('menu_id')->pluck('menu_id');

            $childmenus = RoleMenu::whereIN('role_id', $role_data)->distinct('menu_id')->pluck('menu_id');

            $childmenus_id = Menu::whereIN('id', $childmenus)->where('parent_id', '>', 0)->distinct('menu_id')->pluck('id');

            $menus1 = Menu::whereIn('id', $menu_ids)->where('parent_id', 0)->orderBy('seq', 'asc')->get();

            $menus1->map(function ($item, $key) use ($childmenus_id) {
                $childs_menu = Menu::whereIn('id', $childmenus_id)->where('parent_id', $item->id)->get();
                $item['children'] = $childs_menu;
            });

            foreach ($menus1 as $menu) {
                $menu['name'] = trans('menu.' . $menu->title);
                if (count($menu->children) == 0) {
                    unset($menu->children);
                } else {
                    foreach ($menu->children as $subchild) {
                        $subchild['name'] = trans('menu.' . $subchild->title);
                        $subchild['children'] = [];

                        if (count($subchild->children) == 0) {
                            unset($subchild->children);
                        } else {
                            foreach ($subchild->children as $lowchild) {
                                $lowchild['name'] = trans('menu.' . $lowchild->title);
                                if (count($lowchild->child) == 0) {
                                    unset($lowchild->child);
                                }
                            }
                        }
                    }
                }

            }
            // $roles = Role::whereIn('id', $role_data)->pluck('role_display_name');

//             if(in_array('Manager', $roles)){

//             }else{

//             }

            // $is_manager = in_array('Manager', $roles->toArray());
            // if ($is_manager) {
            //     $emp_seperation = EmpSeperationProcess::
            //         join('hr_employee', 'employee_seperation_process.emp_id', '=', 'hr_employee.id')
            //         ->where('employee_seperation_process.enable_noc_by_manager', 'Yes')
            //         ->where('employee_seperation_process.primary_manager_id', $request->emp_id)
            //         ->where('employee_seperation_process.approved_behalf_id', null)
            //     // ->where('hr_employee.date_of_resignation','!=',null)
            //         ->where('hr_employee.status', 1)
            //         ->get();

            //     if (count($emp_seperation) == 0) {
            //         foreach ($menus1 as $menu) {
            //             if ($menu->title == 'Exit Interview') {
            //                 foreach ($menu->child as $key => $child) {
            //                     if ($child->title == 'NOC') {
            //                         unset($menu->child[$key]);
            //                     }
            //                 }
            //             }
            //         }
            //     }
            // }

            // $is_system_admin = in_array('System Admin', $roles->toArray());

            // if ($is_system_admin) {
            //     $user_details = EmpSeperationProcess::
            //         join('hr_employee', 'employee_seperation_process.emp_id', '=', 'hr_employee.id')
            //         ->with('emp_details')
            //         ->where('employee_seperation_process.enable_noc_by_system_admin', 'Yes')
            //         ->where('employee_seperation_process.system_admin_id', $request->emp_id)
            //         ->where('hr_employee.status', 1)
            //         ->select('employee_seperation_process.*')
            //         ->get();

            //     if (count($user_details) == 0) {
            //         foreach ($menus1 as $menu) {
            //             if ($menu->title == 'Exit Interview') {
            //                 foreach ($menu->child as $key => $child) {
            //                     if ($child->title == 'System Admin NOC') {
            //                         unset($menu->child[$key]);
            //                     }
            //                 }
            //             }
            //         }
            //     }

            // }

            // $emp_exit_form = EmpSeperationProcess::
            //     where('emp_id', $request->emp_id)
            //     ->where('exit_interview_for_emp_enable', 'Yes')
            //     ->get();
            // if (count($emp_exit_form) == 0) {
            //     foreach ($menus1 as $key1 => $menu) {
            //         if ($menu->title == 'Exit Interview') {
            //             foreach ($menu->child as $key => $child) {
            //                 if ($child->title == 'Exit Interview Form') {
            //                     unset($menu->child[$key]);
            //                     if (count($menu->child) == 0) {

            //                         unset($menus1[$key1]);
            //                     }
            //                 }

            //             }

            //         }

            //     }

            // }

            // }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'menu' => $menus1]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * @function: to fetch menu role details.
     *
     * @author: Suprith S
     *
     * @created-on: 3 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function rolemenu()
    {
        try {
            $exit_interview_menu_id = Menu::where('title', 'Exit Interview')->where('parent_id', 0)->value('id');
            $menus = Menu::where('parent_id', 0)
                ->where('id', '!=', $exit_interview_menu_id)
                ->with('children')
                ->select('id', 'title as name')
                ->orderBy('seq', 'asc')
                ->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.menu_added_success'), 'menu' => $menus]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * @function: to fetch parent details.
     *
     * @author: Suprith S
     *
     * @created-on: 3 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function parentMenus()
    {
        try {
            $parentmenus = Menu::where('is_header', 0)->orderBy('title')->get();
            return response()->json(['status' => 'S', 'mesage' => trans('returnmessage.dataretreived'), 'parentmenu' => $parentmenus]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * @function: to fetch menu access details.
     *
     * @author: Suprith S
     *
     * @created-on: 3 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function getmenuaccess($roleid)
    {
        try {
            // $role_data = FndUserRoles::where('user_id', $request->emp_id)->pluck('role_id');

            $selectedmenu = RoleMenu::
                where('role_id', $roleid)
                ->pluck('menu_id')->toArray();
            return response()->json(['status' => 'S', 'mesage' => trans('returnmessage.dataretreived'), 'selected_menu' => $selectedmenu]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * @function: to store menu access details.
     *
     * @author: Suprith S
     *
     * @created-on: 3 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function storemenuaccess(Request $request)
    {
        try {
            $data = array();
            $parentids = array();
            $currenttime = date('Y-m-d h:i:s');
            RoleMenu::where('role_id', $request->role_id)->delete();
            for ($i = 0; $i < count($request->role_access); $i++) {
                $data[] = ['role_id' => $request->role_id, 'menu_id' => $request->role_access[$i], 'created_at' => $currenttime, 'updated_at' => $currenttime];
                $parent_id = Menu::where('id', $request->role_access[$i])->pluck('parent_id')->first();
                if ($parent_id > 0) {
                    $parentids[] = $parent_id;
                }
            }

            $result = array_unique($parentids);
            $is_3rdlvl_exists = 'N';
            foreach ($result as $parent_menu_id) {
                $data[] = ['role_id' => $request->role_id, 'menu_id' => $parent_menu_id, 'created_at' => $currenttime, 'updated_at' => $currenttime];
                $main_parent_id = Menu::where('id', $parent_menu_id)->pluck('parent_id')->first();
                if ($main_parent_id > 0) {
                    $is_3rdlvl_exists = 'Y';
                    $mainparentids[] = $main_parent_id;
                }
            }

            if ($is_3rdlvl_exists == 'Y') {
                $main_result = array_unique($mainparentids);
                foreach ($main_result as $main_parent_menu_id) {
                    $data[] = ['role_id' => $request->role_id, 'menu_id' => $main_parent_menu_id, 'created_at' => $currenttime, 'updated_at' => $currenttime];
                }
            }
            RoleMenu::insert($data);
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

}
