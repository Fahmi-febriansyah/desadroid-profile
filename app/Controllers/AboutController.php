<?php
namespace App\Controllers;

use App\Core\Controller;

class AboutController extends Controller
{
    public function index(): void
    {
        $canonical = $this->request->getScheme() . '://' . $this->request->getHost() . $this->request->getBaseDirUrl() . '/tentang';

        $this->render('about/index', [
            'pageTitle' => 'Tentang Desadroid — IT Consultant & Software House Bogor',
            'metaDescription' => 'Kenali Desadroid, studio teknologi dan IT consultant berbasis di Cikeas Udik, Bogor sejak 2025. Mitra pembuatan website, aplikasi, dan sistem digital untuk UMKM hingga perusahaan di Bogor & Indonesia.',
            'metaKeywords' => 'tentang desadroid, it consultant bogor, software house bogor, jasa pembuatan website bogor, konsultan it cibubur bogor, profil desadroid',
            'metaImage' => 'src/img/DESADROID.jpg',
            'canonical' => $canonical
        ]);
    }
}
