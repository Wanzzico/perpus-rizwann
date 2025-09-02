<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;

class UserComponent extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $nama, $email, $password, $jenis, $id, $cari;

    public function render()
    {
        $layout['titel'] = 'Kelola User';
        if($this->cari!=""){
         $data['user'] = User::where(column: 'nama',operator: 'like', value: '%'.$this->cari.'%')
         ->orWhere('email','like', '%'.$this->cari.'%')
         ->paginate(perPage: 10);
        }else{
          $data['user'] = User::paginate(10);
        }
        
        return view('livewire.user-component', array_merge($data, $layout));
    }
    public function store() {
        $this->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'password' => 'required',
            'jenis' => 'required',
        ],[
            'nama.required' => 'Nama tidak boleh kosong',
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password tidak boleh kosong',
            'jenis.required' => 'Jenis user tidak boleh kosong',
        ]);
        User::create([
            'nama' => $this->nama,
            'email' => $this->email,
            'password' =>$this->password,
            'jenis' => $this->jenis,
        ]);
        session()->flash('success', 'Berhasil Simpan');
        $this->reset();
    }
    public function edit($id) {
        $user = User::find($id);
        $this->nama = $user->nama;
        $this->email = $user->email;
        $this->jenis = $user->jenis;
        $this->id = $user->id;
    }
    public function update()
    {
        $user = User::find($this->id);
        switch (true) {
            case $this->password == "":
                $user->update([
                    'nama' => $this->nama,
                    'email' => $this->email,
                    'jenis' => $this->jenis,
                ]);
                break;
            default:
                $user->update([
                    'nama' => $this->nama,
                    'email' => $this->email,
                    'password' => $this->password,
                    'jenis' => $this->jenis,
                ]);
                break;
        }
        session()->flash('success', 'User berhasil diperbarui.');
        $this->reset();
    }
    public function confrim($id)
    {
        $this->id = $id;
    }
    public function destroy()
    {
        $user = User::find($this->id);
        $user->delete();
        session()->flash('success', 'User berhasil dihapus.');
        $this->reset();
    }
}    