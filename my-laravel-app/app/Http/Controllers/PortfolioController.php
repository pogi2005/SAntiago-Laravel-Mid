<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller

{

    public function index()

    {

        // Your portfolio data - you can modify these details

        $portfolio = [

            'name' => 'Santiago',

            'title' => 'Tech',

            'email' => 'paulsantiago296@pogi.com',

            'phone' => '+',

            'location' => 'PH, Manila',

            'bio' => 'Passionate web developer with 5+ years of experience...',

            'profile_image' => 'https://th.bing.com/th/id/OIP.ZJ9yC39tVMfZcG2rHBaAywHaHa?w=201&h=200&c=7&r=0&o=7&pid=1.7&rm=3',

            'skills' => ['Laravel', 'PHP', 'JavaScript', 'HTML5', 'CSS3'],

            'projects' => [], // Project data

            'experience' => [], // Experience data

            'education' => [], // Education data

            'social_links' => [] // Social media links

        ];

        return view('portfolio.index', compact('portfolio'));

    }

}