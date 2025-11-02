<?php
namespace App\GraphQL\Queries;

use App\Models\User;

class UserQuery
{
    public function list($root, array $args)
    {
        $perPage = $args['first'] ?? 10;
        $orderBy = $args['orderBy'] ?? 'id';
        $orderDir = strtolower($args['orderDir'] ?? 'asc') === 'desc' ? 'desc' : 'asc';

        //include last_login_at via column or relationship (we addede last_login_at field)
        $query = User::select(['id','name','email','last_login_at'])
            ->orderBy($orderBy, $orderDir);

        // Lighthouse expects a paginator shape; return Laravel paginator
        return $query->paginate($perPage);
    }
}