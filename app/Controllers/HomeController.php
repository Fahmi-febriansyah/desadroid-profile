<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Project;
use App\Models\Article;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\ClientLogo;

class HomeController extends Controller
{
    public function index(): void
    {
        $projects = Project::getFeatured(3);
        $articles = Article::getLatest(3);
        $services = Service::getFeatured(6);
        $testimonials = Testimonial::getLatest(3);
        $clientLogos = ClientLogo::getActive();

        $form_flash = $_SESSION['contact_flash'] ?? null;
        unset($_SESSION['contact_flash']);

        $canonical = $this->request->getScheme() . '://' . $this->request->getHost() . $this->request->getBaseDirUrl() . '/';

        $this->render('home/index', [
            'pageTitle' => 'Desadroid — IT Consultant Bogor & Jasa Pembuatan Website Profesional',
            'metaDescription' => 'Cari IT Consultant Bogor & jasa pembuatan website terpercaya? Desadroid melayani bikin website company profile, aplikasi mobile Android/iOS, sistem custom, UI/UX, dan solusi IoT untuk UMKM & perusahaan di Bogor dan Jabodetabek.',
            'metaKeywords' => 'it consultant bogor, jasa pembuatan website bogor, jasa pembuatan web bogor, konsultan it bogor, web developer bogor, software house bogor, jasa bikin website bogor, jasa pembuatan aplikasi mobile bogor, solusi iot bogor, it consultant jabodetabek, desadroid',
            'metaImage' => 'src/img/DESADROID.jpg',
            'canonical' => $canonical,
            'bodyClass' => 'home-v2',
            'extraCss' => ['src/css/home.css'],
            'projects' => $projects,
            'articles' => $articles,
            'services' => $services,
            'testimonials' => $testimonials,
            'clientLogos' => $clientLogos,
            'form_flash' => $form_flash
        ]);
    }
}
