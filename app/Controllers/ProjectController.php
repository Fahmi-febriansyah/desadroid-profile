<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Project;

class ProjectController extends Controller
{
    public function index(): void
    {
        $projects = Project::getAll();
        $categories = Project::getCategories();
        $completedCount = 0;
        foreach ($projects as $p) {
            if (intval($p['progress'] ?? 0) >= 100) {
                $completedCount++;
            }
        }

        $canonical = $this->request->getScheme() . '://' . $this->request->getHost() . $this->request->getBaseDirUrl() . '/proyek';

        $this->render('projects/index', [
            'pageTitle' => 'Portofolio Proyek & Studi Kasus — Desadroid IT Consultant Bogor',
            'metaDescription' => 'Lihat portofolio proyek website, aplikasi mobile, sistem enterprise, dan solusi IoT yang dikembangkan oleh Desadroid IT Consultant di Bogor.',
            'metaKeywords' => 'portofolio proyek desadroid, studi kasus website, jasa pembuatan aplikasi bogor, proyek iot, software house bogor',
            'metaImage' => 'src/img/DESADROID.jpg',
            'canonical' => $canonical,
            'projects' => $projects,
            'categories' => $categories,
            'completedCount' => $completedCount,
        ]);
    }

    public function detail(string $slug = ''): void
    {
        $slug = trim($slug);
        if ($slug === '') {
            $this->renderNotFound();
            return;
        }

        $project = Project::getBySlug($slug);
        if (!$project) {
            $this->renderNotFound();
            return;
        }

        $related = Project::getRelated((int)$project['id'], 3);
        $scheme = $this->request->getScheme();
        $host = $this->request->getHost();
        $baseDirUrl = $this->request->getBaseDirUrl();
        $canonical = $scheme . '://' . $host . $baseDirUrl . '/proyek/' . rawurlencode($project['slug']);

        $heroImg = '';
        if (!empty($project['image_url'])) {
            $assetPath = \App\Core\View::asset($project['image_url']);
            $heroImg = (strpos($assetPath, 'http') === 0) ? $assetPath : $scheme . '://' . $host . $assetPath;
        }

        $metaDesc = mb_strimwidth(trim(strip_tags((string)($project['description'] ?: $project['details'] ?: ''))), 0, 155, '...');

        $featuresList = [];
        if (!empty($project['features'])) {
            $lines = preg_split('/\r\n|\r|\n/', (string)$project['features']);
            foreach ($lines as $ln) {
                $ln = trim(ltrim($ln, "-•* \t"));
                if ($ln !== '') {
                    $featuresList[] = $ln;
                }
            }
        }

        $techList = [];
        if (!empty($project['tech_stack'])) {
            foreach (explode(',', (string)$project['tech_stack']) as $t) {
                $t = trim($t);
                if ($t !== '') {
                    $techList[] = $t;
                }
            }
        }

        $this->render('projects/detail', [
            'pageTitle' => $project['title'] . ' — Portofolio Proyek Desadroid',
            'metaDescription' => $metaDesc,
            'metaImage' => $heroImg !== '' ? $heroImg : 'src/img/DESADROID.jpg',
            'heroImg' => $heroImg,
            'canonical' => $canonical,
            'project' => $project,
            'related' => $related,
            'featuresList' => $featuresList,
            'techList' => $techList,
            'hasDirectLink' => Project::canShowDirectLink($project),
            'hasCodeLink' => Project::canShowCodeLink($project),
            'detailsHtml' => Project::sanitizeDetailsHtml($project['details'] ?? ''),
        ]);
    }

    private function renderNotFound(): void
    {
        $this->response->setStatusCode(404);
        $this->render('errors/404', [
            'pageTitle' => '404 — Proyek Tidak Ditemukan | Desadroid',
            'metaDescription' => 'Maaf, halaman detail proyek yang Anda cari tidak ditemukan atau bersifat privat.',
            'metaRobots' => 'noindex, follow',
        ]);
    }
}
