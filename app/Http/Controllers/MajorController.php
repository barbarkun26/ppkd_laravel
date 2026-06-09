<?php




namespace App\Http\Controllers;

use App\Models\Majors;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;


class MajorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $majors = Majors::orderByDesc('id')->get(); // ambil semua major, urut dari terbaru
        $title = "Major Managemet";
        return view('major.index', compact('majors', 'title'));
        // ada di folder user, nama filenya index
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = "Create New Major";
        return view('major.create', compact('title')); // hanya buka halaman form kosong
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required',
            'is_active' => 'required',

        ]);
        Majors::create($request->all());
        Alert::success('Success!!', 'Create major success');
        // toast('Your Post as been submited!', 'success');
        return redirect()->to('major');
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
        $title = "Edit Major";
        // $edit = User::find($id); //blank
        $edit = Majors::findOrFail($id); //404
        return view('major.edit', compact('title', 'edit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = [
            'name' => $request->name,
            'is_active' => $request->is_active,
        ];

        Majors::find($id)->update($data);
        return redirect()->to('major');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Majors::find($id)->delete();
        return redirect()->to('major');
    }
}
