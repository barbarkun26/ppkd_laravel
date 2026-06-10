<?php




namespace App\Http\Controllers;

use App\Models\Instructor;
use App\Models\Majors;
// use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class InstructorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $instructors = Instructor::with('major', 'user')->orderByDesc('id')->get(); // ambil semua student, urut dari terbaru
        // return $students; //untuk debug pakai return ataupun dd
        // dd($students);
        $title = "instructors Managemet";
        return view('Instructor.index', compact('instructors', 'title'));
        // ada di folder user, nama filenya index
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = "Create New Instructor";
        $majors = Majors::get();
        return view('instructor.create', compact('title', 'majors')); // hanya buka halaman form kosong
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
            Instructor::create([
                'name' => $request->name,
                'user_id' => $user->id,
                'major_id' => $request->major_id,
                'phone' => $request->phone
            ]);
            DB::commit();
            Alert::success('Success!!', 'Create Instructor success');
            // toast('Your Post as been submited!', 'success');
            return redirect()->to('instructor');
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
        $title = "Edit Instructor";
        // $edit = User::find($id); //blank
        $edit = Instructor::findOrFail($id); //404
        $majors = Majors::get();
        return view('instructor.edit', compact('title', 'edit', 'majors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Instructor $instructor)
    {
        DB::beginTransaction();
        try {
            $dataUser = [
                'name' => $request->name,
                'email' => $request->email
            ];
            $user = $instructor->user;
            // jika user ingin mengganti password
            if ($request->filled('password')) {
                $dataUser['password'] = $request->password;
            }

            $user->update($dataUser);

            $data = [
                'major_id' => $request->major_id,
                'name' => $request->name,
                'phone' => $request->phone,
                // 'email' => $request->email,
                // 'password' => $request->password
            ];
            $instructor->update($data);
            DB::commit();
            Alert::success('Success!!!', "Update instructor Success");
            return redirect()->to('instructor');
        } catch (\Throwable $th) {
            DB::rollBack();
            Alert::error('Fail!', $th->getMessage());
            return back()->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Instructor::find($id)->delete();
        return redirect()->to('instructor');
    }
}
