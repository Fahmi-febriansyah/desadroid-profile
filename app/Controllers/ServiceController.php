<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index(): void
    {
        $services = Service::getAll();
        $serviceFeatures = Service::getDefaultFeatures();
        $canonical = $this->request->getScheme() . '://' . $this->request->getHost() . $this->request->getBaseDirUrl() . '/layanan';

        $this->render('services/index', [
            'pageTitle' => 'Layanan IT Consultant & Jasa Pembuatan Website Bogor — Desadroid',
            'metaDescription' => 'Layanan lengkap Desadroid Bogor: jasa pembuatan website SEO-friendly & e-commerce, sistem informasi custom, aplikasi Android & iOS, desain UI/UX, konsultasi arsitektur IT, dan solusi IoT.',
            'metaKeywords' => 'layanan it consultant bogor, jasa pembuatan website bogor, jasa bikin web company profile bogor, jasa pembuatan aplikasi android bogor, jasa ui ux bogor, jasa sistem informasi custom, konsultan it jabodetabek, solusi iot bogor',
            'metaImage' => 'src/img/DESADROID.jpg',
            'canonical' => $canonical,
            'services' => $services,
            'serviceFeatures' => $serviceFeatures
        ]);
    }
}
