<?php
namespace App\Http\Controllers; use App\Models\{Employee,Department}; use Illuminate\Http\Request; use Illuminate\Validation\Rule;
class EmployeeController extends Controller {
private function rules($id=null){return ['employee_code'=>['required','string','max:30',Rule::unique('employees')->ignore($id)],'name'=>'required|string|max:255','email'=>['required','email','max:255',Rule::unique('employees')->ignore($id)],'phone'=>'nullable|string|max:30','department_id'=>'nullable|exists:departments,id','designation'=>'required|string|max:120','salary'=>'required|numeric|min:0','joining_date'=>'required|date','status'=>['required',Rule::in(['Active','Inactive'])]];}
public function index(Request $r){$departments=Department::orderBy('name')->get();$employees=Employee::with('department')->when($r->search,fn($q,$s)=>$q->where(fn($x)=>$x->where('name','like',"%$s%")->orWhere('email','like',"%$s%")->orWhere('employee_code','like',"%$s%")))->when($r->department,fn($q,$d)=>$q->where('department_id',$d))->orderBy('name')->paginate(10)->withQueryString();return view('employees.index',compact('employees','departments'));}
public function create(){ $employee=new Employee; $departments=Department::orderBy('name')->get();return view('employees.form',compact('employee','departments'));}
public function store(Request $r){Employee::create($r->validate($this->rules()));return redirect()->route('employees.index')->with('success','Employee added.');}
public function show(Employee $employee){$employee->load('department');return view('employees.show',compact('employee'));}
public function edit(Employee $employee){$departments=Department::orderBy('name')->get();return view('employees.form',compact('employee','departments'));}
public function update(Request $r,Employee $employee){$employee->update($r->validate($this->rules($employee->id)));return redirect()->route('employees.index')->with('success','Employee updated.');}
public function destroy(Employee $employee){$employee->delete();return back()->with('success','Employee deleted with associated attendance and leave records.');}
}
