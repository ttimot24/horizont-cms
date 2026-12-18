<?php

namespace App\Model;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Visits extends Model
{
    protected $table = 'visits';

    const UPDATED_AT = null;

    public static function newVisitor(Request $request): ?Visits
    {
        $visit = null;

        try {

            $visit = new Visits;
            $visit->ip = $request->ip();
            $visit->host_name = gethostbyaddr($request->ip());
            $visit->client_browser = $request->header('user_agent');

            $visit->save();

        } catch (\Exception $exception) {
            //  if($request->input('debug')=='true'){ throw $exception; }
            // do nothing
        }

        return $visit;
    }

    public function getCreatedAtAttribute(): Carbon
    {
        return new Carbon($this->created_at);
    }
}
