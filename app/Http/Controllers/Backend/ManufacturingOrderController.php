<?php

namespace App\Http\Controllers\BackEnd;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\ManufacturingOrderRequest;
use App\Models\ManufacturingOrder;
use Illuminate\Http\Request;

class ManufacturingOrderController extends Controller
{
    public function index()
    {

        $manufacturing_orders = ManufacturingOrder::latest()->paginate(10);
        return view('backend.manufacturing_order.index', compact('manufacturing_orders'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        return view('backend.manufacturing_order.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ManufacturingOrderRequest $request)
    {
        ManufacturingOrder::create($request->all());

        return redirect()->route('admin.products.index')->with('success', 'تم إنشاء أمر التصنيع بنجاح');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return view('backend.tags.show');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $manufacturing_order = ManufacturingOrder::findOrFail($id);
        return view('backend.manufacturing_order.edit', compact('manufacturing_order'));
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ManufacturingOrderRequest $request, $id)
    {
        $manufacturingOrder = ManufacturingOrder::findOrFail($id);

        $manufacturingOrder->update($request->all());

        return redirect()->route('admin.manufacturing-order.index')->with('success', 'تم تحديث أمر التصنيع بنجاح');
    }



    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
 public function destroy($id)
{
    $manufacturingOrder = ManufacturingOrder::findOrFail($id);

    $manufacturingOrder->delete();

    return redirect()->route('admin.manufacturing-order.index')->with('success', 'تم حذف أمر التصنيع بنجاح');
}
}
