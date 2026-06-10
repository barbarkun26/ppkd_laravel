<?php




namespace App\Http\Controllers;

use App\Models\Majors;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;



class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::with('major', 'user')->orderByDesc('id')->get(); // ambil semua student, urut dari terbaru
        // return $students; //untuk debug pakai return ataupun dd
        // dd($students);
        $title = "Student Managemet";
        return view('student.index', compact('students', 'title'));
        // ada di folder user, nama filenya index
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = "Create New Student";
        $majors = Majors::get();
        return view('student.create', compact('title', 'majors')); // hanya buka halaman form kosong
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'major_id' => 'required',
            'name' => 'required',
            'phone' => 'nullable',

        ]);

        DB::beginTransaction();
        try {
            // insert user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password,

            ]);
            // insert student
            Student::create([
                'name' => $request->name,
                'user_id' => $user->id,
                'major_id' => $request->major_id,
                'phone' => $request->phone
            ]);
            DB::commit();
            Alert::success('Success!!', 'Create student success');
            // toast('Your Post as been submited!', 'success');
            return redirect()->to('student');
        } catch (\Throwable $th) {
            DB::rollBack();
            return $th->getMessage();
            Alert::error('Fail!', $th->getMessage());
            return back()->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $title = "Edit Student";
        // $edit = User::find($id); //blank
        $edit = Student::with('user')->find($id); //404
        $majors = Majors::get();
        return view('student.edit', compact('title', 'edit', 'majors'));
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, Student $student)
    // root model binding
    {
        DB::beginTransaction();
        try {
            $dataUser = [
                'name' => $request->name,
                'email' => $request->email
            ];
            $user = $student->user;
            // jika user ingin mengganti password
            if ($request->filled('password')) {
                $dataUser['password'] = $request->password;
            }

            $user->update($dataUser);

            $data = [
                'major_id' => $request->major_id,
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                // 'password' => $request->password
            ];
            $student->update($data);
            DB::commit();
            Alert::success('Success!!!', "Update student Success");
            return redirect()->to('student');
        } catch (\Throwable $th) {
            DB::rollBack();
            Alert::error('Fail!', $th->getMessage());
            return back()->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {

        try {
            $student->user()->delete();
            Alert::success('success!!', 'Delete Student success');
            return redirect()->to('student');
        } catch (\Throwable $th) {
            DB::rollBack();
            Alert::error('fail!!', $th->getMessage());
            return back();
        }
    }
}
