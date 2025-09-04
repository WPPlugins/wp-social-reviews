<?php

namespace WPSocialReviews\App\Models;

use WPSocialReviews\App\Models\Model;
use WPSocialReviews\Framework\Support\Arr;

class Template extends Model
{
    protected static $type = 'wp_social_reviews';

    protected $table = 'posts';

    public static function boot()
    {
        static::creating(function ($model) {
            $model->post_type   = static::$type;
            $model->post_status = 'publish';
        });

        static::addGlobalScope(function ($builder) {
            $builder->where('post_type', static::$type);
            $builder->where('post_status', 'publish');
        });
    }

    /**
     * $searchable Columns in table to search
     * @var array
     */
    protected $searchable = [
        'ID',
        'post_title',
        'post_content'
    ];

    /**
     * Local scope to filter subscribers by search/query string
     *
     * @param \WPSocialReviews\Framework\Database\Query\Builder $query
     * @param string $search
     *
     * @return \WPSocialReviews\Framework\Database\Query\Builder
     */
    public function scopeSearchBy($query, $search)
    {
        if ($search) {
            $fields = $this->searchable;
            $query->where(function ($query) use ($fields, $search) {
                $query->where(array_shift($fields), 'LIKE', "%$search%");
                foreach ($fields as $field) {
                    $query->orWhere($field, 'LIKE', "$search%");
                }
            });
        }

        return $query;
    }

    public static function getAllTemplates()
    {
        $perPage   = (new Model())->getPerPage();
        $whereArgs = array(
            'post_type'   => 'wp_social_reviews',
            'post_status' => 'publish',
        );

        $query = Template::searchBy($_REQUEST['search'])
                         ->orderBy('ID', 'desc');

        foreach ($whereArgs as $key => $where) {
            $query->where($key, $where);
        }

        return $query->paginate($perPage);
    }

    public function getConfig()
    {
        return get_post_meta($this->ID, '_wpsr_template_config', true);
    }

    public function getPlatformNames()
    {
        return $this->getConfig();
        //return Arr::get($config, 'platform', []);
    }

}
