<?php




namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Majors;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;


class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::with('major')->orderByDesc('id')->get(); // ambil semua student, urut dari terbaru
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
        Student::create($request->all());
        Alert::success('Success!!', 'Create student success');
        // toast('Your Post as been submited!', 'success');
        return redirect()->to('student');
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
        $edit = Student::findOrFail($id); //404
        $majors = Majors::get();
        return view('student.edit', compact('title', 'edit', 'majors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = [
            'major_id' => $request->major_id,
            'name' => $request->name,
            'phone' => $request->phone
        ];

        Student::find($id)->update($data);
        return redirect()->to('student');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Student::find($id)->delete();
        return redirect()->to('student');
    }
}
