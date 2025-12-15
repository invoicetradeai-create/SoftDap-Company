<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display the home page.
     *
     * @return \Illuminate\View\View
     */
    public function home()
    {
        return view('layouts.home');
    }

    /**
     * Display the about us page.
     *
     * @return \Illuminate\View\View
     */
    public function about()
    {
        return view('layouts.about');
    }

    /**
     * Display the Services page.
     *
     * @return \Illuminate\View\View
     */
    public function Services()
    {
        return view('layouts.Services');
    }

    /**
     * Display the pricing page.
     *
     * @return \Illuminate\View\View
     */
    public function pricing()
    {
        return view('layouts.pricing');
    }

    // /**
    //  * Display the contact us page.
    //  *
    //  * @return \Illuminate\View\View
    //  */
    // public function contact()
    // {
    //     return view('layouts.contactus');
    // }
}
