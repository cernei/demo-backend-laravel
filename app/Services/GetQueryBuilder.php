<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class GetQueryBuilder
{
    /**
     * Build and execute a query using the schema for the requested entity.
     */
    public function run(Request $request): LengthAwarePaginator|Collection
    {
        $params = $request->all();
        $schemas = config('query');

        if (key_exists($params['entity'], $schemas)) {
            $schema = $schemas[$params['entity']];
            $joins = [];
            foreach ($schema['select'] as $field) {
                if (str_contains($field, '.')) {
                    $joins[] = explode('.', $field)[0];
                }
            }
            if ($joins) {
                $newSelect = [];
                foreach ($schema['select'] as $field) {
                    if (str_contains($field, '.') || str_contains($field, ' ')) {
                        $newSelect[] = $field;
                    } else {
                        $newSelect[] = $schema['table'] . '.' . $field;
                    }
                }
                $schema['select'] = $newSelect;
            }
            $qb = DB::table($schema['table'])->selectRaw(implode(', ', $schema['select']));

            if (count($joins)) {
                foreach ($joins as $joinTable) {
                    $qb = $qb->join($joinTable, $schema['join'][$joinTable][0], '=', $schema['join'][$joinTable][1]);
                }
            }

            if ($params['filters']) {
                foreach ($params['filters'] as $key => $filter) {
                    if ($filter['value']) {
                        if (in_array($key, $schema['where'])) {
                            $qb = $qb->where($key, 'like', $filter['value'] . '%');
                        }
                        if (isset($schema['whereFullText']) && in_array($key, $schema['whereFullText'])) {
                            $qb = $qb->whereRaw(
                                $key . "_search @@ plainto_tsquery('english', ?)",
                                [$filter['value']]
                            );
                        }
                    }
                }
            }
            $qb = $qb->orderBy('id', 'DESC');
            if ($params['sort']) {
                if (in_array($params['sort']['field'], $schema['select'])) {
                    $qb = $qb->orderBy($params['sort']['field'], $params['sort']['order'] === -1 ? 'DESC' : 'ASC');
                }
            }

            if ($schema['paginate']) {
                $result = $qb->paginate($schema['paginate'] ?? 10);
            } else {
                $result = $qb->get();
            }
        } else {
            throw new \InvalidArgumentException('No `' . $params['entity'] . '` schema found');
        }

        return $result;
    }
}
