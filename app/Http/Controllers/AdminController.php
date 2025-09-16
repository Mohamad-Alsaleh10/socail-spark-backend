<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Portfolio;
use App\Models\Message;
use App\Http\Requests\ServiceRequest;
use App\Http\Requests\PortfolioRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard with all data.
     */
    public function dashboard()
    {
        $services = Service::all();
        $portfolios = Portfolio::all();
        $messages = Message::all();

        return view('admin.dashboard', [
            'services' => $services,
            'portfolios' => $portfolios,
            'messages' => $messages,
            'servicesCount' => $services->count(),
            'portfolioCount' => $portfolios->count(),
            'messagesCount' => $messages->count(),
        ]);
    }

    /**
     * Show the form for creating a new service.
     */
    public function createService()
    {
        return view('admin.create-service');
    }

    /**
     * Store a newly created service.
     */
    public function storeService(ServiceRequest $request)
    {
        Service::create($request->validated());
        return redirect()->route('admin.dashboard')->with('status', 'تم إضافة الخدمة بنجاح.');
    }

    /**
     * Show the form for editing the specified service.
     */
    public function editService(Service $service)
    {
        return view('admin.edit-service', compact('service'));
    }

    /**
     * Update the specified service.
     */
    public function updateService(ServiceRequest $request, Service $service)
    {
        $service->update($request->validated());
        return redirect()->route('admin.dashboard')->with('status', 'تم تحديث الخدمة بنجاح.');
    }

    /**
     * Remove the specified service.
     */
    public function destroyService(Service $service)
    {
        $service->delete();
        return redirect()->route('admin.dashboard')->with('status', 'تم حذف الخدمة بنجاح.');
    }

    /**
     * Show the form for creating a new portfolio.
     */
    public function createPortfolio()
    {
        return view('admin.create-portfolio');
    }

    /**
     * Store a newly created portfolio.
     */
    public function storePortfolio(PortfolioRequest $request)
    {
        $validatedData = $request->validated();

        if($request->hasFile('image')){
            $path = $request->file('image')->store('portfolio', 'public');
            $validatedData['image'] = $path;
        }

        Portfolio::create($validatedData);
        return redirect()->route('admin.dashboard')->with('status', 'تم إضافة المشروع بنجاح.');
    }

    /**
     * Show the form for editing the specified portfolio.
     */
    public function editPortfolio(Portfolio $portfolio)
    {
        return view('admin.edit-portfolio', compact('portfolio'));
    }

    /**
     * Update the specified portfolio.
     */
    public function updatePortfolio(PortfolioRequest $request, Portfolio $portfolio)
    {
        $validatedData = $request->validated();

        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($portfolio->image) {
                Storage::disk('public')->delete($portfolio->image);
            }
            $path = $request->file('image')->store('portfolio', 'public');
            $validatedData['image'] = $path;
        }

        $portfolio->update($validatedData);
        return redirect()->route('admin.dashboard')->with('status', 'تم تحديث المشروع بنجاح.');
    }

    /**
     * Remove the specified portfolio.
     */
    public function destroyPortfolio(Portfolio $portfolio)
    {
        // Delete the image from storage
        if ($portfolio->image) {
            Storage::disk('public')->delete($portfolio->image);
        }

        $portfolio->delete();
        return redirect()->route('admin.dashboard')->with('status', 'تم حذف المشروع بنجاح.');
    }
}
