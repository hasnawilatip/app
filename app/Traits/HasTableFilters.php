<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

trait HasTableFilters
{
    /**
     * Apply filters and sorting to query
     */
    public function applyTableFilters(Builder $query, Request $request, array $config = [])
    {
        // Default configuration
        $defaultConfig = [
            'searchable_columns' => [],
            'sortable_columns' => [],
            'filterable_columns' => [],
            'default_sort' => 'id',
            'default_direction' => 'desc',
            'per_page_options' => [10, 25, 50, 100],
            'default_per_page' => 25
        ];

        $config = array_merge($defaultConfig, $config);

        // Apply search
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm, $config) {
                foreach ($config['searchable_columns'] as $column) {
                    if (strpos($column, '.') !== false) {
                        // Handle relationship columns
                        $parts = explode('.', $column);
                        $relation = $parts[0];
                        $relationColumn = $parts[1];
                        $q->orWhereHas($relation, function($subQuery) use ($relationColumn, $searchTerm) {
                            $subQuery->where($relationColumn, 'LIKE', "%{$searchTerm}%");
                        });
                    } else {
                        // Handle direct columns
                        $q->orWhere($column, 'LIKE', "%{$searchTerm}%");
                    }
                }
            });
        }

        // Apply additional filters
        foreach ($config['filterable_columns'] as $column => $filterConfig) {
            if ($request->has($column) && !empty($request->$column)) {
                $value = $request->$column;
                
                if (isset($filterConfig['type'])) {
                    switch ($filterConfig['type']) {
                        case 'exact':
                            $query->where($column, $value);
                            break;
                        case 'date_range':
                            if ($column === 'date_from') {
                                $query->where($filterConfig['column'], '>=', $value);
                            } elseif ($column === 'date_to') {
                                $query->where($filterConfig['column'], '<=', $value);
                            }
                            break;
                        case 'relationship':
                            $query->whereHas($filterConfig['relation'], function($q) use ($filterConfig, $value) {
                                $q->where($filterConfig['column'], $value);
                            });
                            break;
                        case 'in':
                            $query->whereIn($column, is_array($value) ? $value : [$value]);
                            break;
                        default:
                            $query->where($column, 'LIKE', "%{$value}%");
                    }
                } else {
                    $query->where($column, $value);
                }
            }
        }

        // Apply sorting
        $sortBy = $request->get('sort_by', $config['default_sort']);
        $sortDirection = $request->get('sort_direction', $config['default_direction']);

        if (in_array($sortBy, $config['sortable_columns'])) {
            if (strpos($sortBy, '.') !== false) {
                // Handle relationship sorting
                $parts = explode('.', $sortBy);
                $relation = $parts[0];
                $relationColumn = $parts[1];
                $query->join($relation, function($join) use ($relation) {
                    $join->on($relation . '.id', '=', $this->getTable() . '.' . $relation . '_id');
                })->orderBy($relation . '.' . $relationColumn, $sortDirection);
            } else {
                $query->orderBy($sortBy, $sortDirection);
            }
        } else {
            $query->orderBy($config['default_sort'], $config['default_direction']);
        }

        return $query;
    }

    /**
     * Get pagination with filters
     */
    public function getPaginatedResults(Builder $query, Request $request, array $config = [])
    {
        $perPage = $request->get('per_page', $config['default_per_page'] ?? 25);
        $perPageOptions = $config['per_page_options'] ?? [10, 25, 50, 100];
        
        if (!in_array($perPage, $perPageOptions)) {
            $perPage = $config['default_per_page'] ?? 25;
        }

        return $query->paginate($perPage)->appends($request->query());
    }

    /**
     * Get filter options for dropdowns
     */
    public function getFilterOptions(string $model, string $column, string $label = null)
    {
        $modelClass = "App\\Models\\{$model}";
        if (!class_exists($modelClass)) {
            return [];
        }

        $labelColumn = $label ?? $column;
        return $modelClass::select($column, $labelColumn)
            ->distinct()
            ->orderBy($labelColumn)
            ->pluck($labelColumn, $column)
            ->toArray();
    }

    /**
     * Export data to various formats
     */
    public function exportData(Builder $query, string $format = 'xlsx', string $filename = null)
    {
        $filename = $filename ?? (class_basename($this) . '_' . date('Y-m-d_H-i-s'));
        
        $data = $query->get();
        
        switch (strtolower($format)) {
            case 'csv':
                return $this->exportToCsv($data, $filename);
            case 'xlsx':
                return $this->exportToExcel($data, $filename);
            case 'pdf':
                return $this->exportToPdf($data, $filename);
            default:
                throw new \InvalidArgumentException("Unsupported export format: {$format}");
        }
    }

    /**
     * Export to CSV
     */
    private function exportToCsv($data, $filename)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}.csv\"",
        ];

        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fwrite($file, "\xEF\xBB\xBF");
            
            if ($data->isNotEmpty()) {
                // Header row
                fputcsv($file, array_keys($data->first()->toArray()));
                
                // Data rows
                foreach ($data as $row) {
                    fputcsv($file, array_values($row->toArray()));
                }
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export to Excel (requires maatwebsite/excel package)
     */
    private function exportToExcel($data, $filename)
    {
        // This would require maatwebsite/excel package
        // For now, fallback to CSV
        return $this->exportToCsv($data, $filename);
    }

    /**
     * Export to PDF (requires dompdf or similar package)
     */
    private function exportToPdf($data, $filename)
    {
        // This would require dompdf or similar package
        // For now, fallback to CSV
        return $this->exportToCsv($data, $filename);
    }

    /**
     * Apply date filter to query
     */
    public function applyDateFilter($query, $request, $column)
    {
        if ($request->filled('tanggal_dari')) {
            $query->whereDate($column, '>=', $request->tanggal_dari);
        }
        
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate($column, '<=', $request->tanggal_sampai);
        }
        
        if ($request->filled('bulan')) {
            $query->whereMonth($column, $request->bulan);
        }
        
        if ($request->filled('tahun')) {
            $query->whereYear($column, $request->tahun);
        }
    }

    /**
     * Apply select filter to query
     */
    public function applySelectFilter($query, $request, $column)
    {
        if ($request->filled($column)) {
            $query->where($column, $request->input($column));
        }
    }

    /**
     * Apply search filter to query
     */
    public function applySearch($query, $request, $searchableColumns = [])
    {
        if ($request->filled('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm, $searchableColumns) {
                foreach ($searchableColumns as $column) {
                    if (strpos($column, '.') !== false) {
                        // Handle relationship columns
                        $parts = explode('.', $column);
                        $relation = $parts[0];
                        $relationColumn = $parts[1];
                        $q->orWhereHas($relation, function($subQuery) use ($relationColumn, $searchTerm) {
                            $subQuery->where($relationColumn, 'LIKE', "%{$searchTerm}%");
                        });
                    } else {
                        // Handle direct columns
                        $q->orWhere($column, 'LIKE', "%{$searchTerm}%");
                    }
                }
            });
        }
    }

    /**
     * Apply sorting to query
     */
    public function applySorting($query, $request, $defaultColumn = 'id', $defaultDirection = 'desc')
    {
        $sortColumn = $request->input('sort', $defaultColumn);
        $sortDirection = $request->input('direction', $defaultDirection);
        
        // Validate sort direction
        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = $defaultDirection;
        }
        
        $query->orderBy($sortColumn, $sortDirection);
    }
}
