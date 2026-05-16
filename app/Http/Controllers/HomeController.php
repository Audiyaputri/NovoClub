<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home()
    {
        return view('home', [
            'title' => 'Home Page'
        ]);
    }

    public function activity()
    {
        return view('activity', [
            'title' => 'Activity Page'
        ]);
    }

    public function about()
    {
    return view('about', [
        'title' => 'About NovoClub',
        'community' => 'NovoClub',
        'tagline' => 'Komunitas mahasiswa kreatif dan inovatif',
        'focus' => 'Teknologi, desain, dan pengembangan digital',
        'vision' => 'Membangun mahasiswa yang berani berkembang dan memberikan dampak positif melalui teknologi.',
        'mission' => 'Menjadi wadah belajar, berkolaborasi, dan berkarya bagi mahasiswa yang tertarik di bidang digital dan kreativitas.'
    ]);
}
}