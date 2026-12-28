<?php

namespace App\Models;

use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\Model;
use Config\AdminContent;
use CodeIgniter\Exceptions\PageNotFoundException;

class AdminContentModel extends Model
{
    protected $table = 'homepage_contents';

    public static function definition(string $resource): array
    {
        return AdminContent::RESOURCES[$resource] ?? throw PageNotFoundException::forPageNotFound();
    }

    /** A promo item has no name of its own, so it is read together with its catalog product. */
    private function source(string $resource): BaseBuilder
    {
        $definition = self::definition($resource);
        $table = $definition['table'];
        if ($resource === 'homepage') {
            // Settings and partners share this table but have their own pages and permissions.
            return $this->db->table($table)->whereNotIn('section_key', [\Config\TitleAnimation::SECTION, \App\Services\SiteTimezone::SECTION,
                \Config\SectionTitles::SECTION, PublicContentModel::PARTNER_SECTION]);
        }
        if (isset($definition['section'])) {
            return $this->db->table($table)->where('section_key', $definition['section']);
        }
        if ($resource !== 'produk-promo') {
            return $this->db->table($table);
        }

        return $this->db->newQuery()->fromSubquery($this->db->table($table . ' i')->select('i.*, p.name, p.normal_price')->join('products p', 'p.id = i.product_id'), 'items');
    }

    public function record(string $resource, int $id): ?array
    {
        return $this->source($resource)->where('id', $id)->get()->getRowArray();
    }

    /** @param list<int> $ids */
    public function records(string $resource, array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        return $this->source($resource)->whereIn('id', $ids)->orderBy('id', 'DESC')->get()->getResultArray();
    }

    public function listing(string $resource, string $search, string $active, int $page, int $category = 0): array
    {
        $definition = self::definition($resource);
        $query = $this->source($resource);
        if ($search !== '') {
            $query->like($definition['name'], $search);
        }
        if ($active !== '' && isset($definition['fields']['is_active'])) {
            $query->where('is_active', (int) $active);
        }
        if ($category > 0) {
            $query->where('category_id', $category);
        }
        $total = $query->countAllResults(false);
        $page = min(max(1, $page), max(1, (int) ceil($total / 15)));

        if (in_array($resource, ['cabang', 'banner-promo', 'produk-promo', 'kemitraan-umkm'], true)) {
            $query->orderBy('display_order')->orderBy('id');
        } else {
            $query->orderBy('id', 'DESC');
        }
        return ['rows' => $query->limit(15, ($page - 1) * 15)->get()->getResultArray(), 'total' => $total, 'page' => $page];
    }
}
