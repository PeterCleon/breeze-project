<?php

namespace App\Http\Controllers;

use App\Enums\StoreStatus;
use App\Models\Store;
use GuzzleHttp\Middleware;
use Illuminate\Http\Request;
use App\Http\Requests\StoreRequest;
use Illuminate\Routing\Controllers;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class StoreController extends Controller
{

    public function list(){
        $stores = Store::query()
        // ->with('user', fn($query) => $query->select(['id', 'name']))
        ->with('user:id,name')
        ->withCount('products')
        ->latest()
        ->paginate(8);

        // return $stores;
        return view('stores.list',[
            'stores' => $stores,
            'isAdmin' => auth()->user()->isAdmin()//tidak error. 
        ]);    
    }

    public function approve(Store $store){
        $store->status = StoreStatus::ACTIVE;
        $store->save();

        return back();
    }

    public function mine(Request $request){
        $stores = Store::query()
        ->where('user_id', $request->user()->id)
        ->latest()
        ->paginate(8);
        return view('stores.mine',[
            'stores' => $stores,
        ]);  
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stores = Store::query()
        ->where('status', StoreStatus::ACTIVE)
        ->latest()
        ->get();


        return view('stores.index',[
            'stores' => $stores
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('stores.form', [
            'store' => new Store(),
            'page_meta' => [
                'title' => 'Create a Store',
                'description' => 'Create a New Store',
                'url' => route('stores.store'),
                'method' => 'POST',
                'btnText' => 'Create'
            ]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        // dd($request->validated());
        // dd($request->user());
        $file = $request->file('logo');
        // dd([
        //     ...$request->validated(),
        //     ...['logo' => $file->store('images/stores')]
        // ]);
        $request->user()->stores()->create([
            ...$request->validated(),
            ...['logo' => $file->store('images/stores')]
        ]);
        return to_route('stores.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Store $store)
    {
        // return $store->loadCount('products');
        return view('stores.show', [
            'store' => $store->loadCount('products'),
            'products' => $store->products()->latest()->paginate(12)
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Store $store)
    {
        // abort_if($request->user()->isNot($store->user), 401);
        Gate::authorize('update', $store);
        return view('stores.form', [
            'store' => $store,
            'page_meta' => [
                'title' => 'Edit',
                'description' => 'edit'. $store->name,
                'url' => route('stores.update', $store),
                'method' => 'PUT',
                'btnText' => 'Update'
            ]
        ]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreRequest $request, Store $store)
    {
        // dd('update');
        if($request->hasFile('logo')){
            Storage::delete($store->logo);
            $file = $request->file(key: 'logo')->store('images/stores');
        }else{
            $file = $store->logo;
        }


        $store->update([
            'name' => $request->name,
            'description' => $request->description,
            'logo' => $file
        ]);
        
        return to_route('stores.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Store $store)
    {
        //
    }
}
