<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public $status;
    public $message;
    public $resource;

    public function __construct($status, $message, $resource)
    {
        parent::__construct($resource);
        $this->status = $status;
        $this->message = $message;
    }

    public function toArray($request)
    {
        // Pastikan field penting seperti house_number ikut ditampilkan
        return [
            'success' => $this->status,
            'message' => $this->message,
            'data' => $this->when($this->resource, function () {
                // Kalau datanya adalah satu user
                if (is_object($this->resource) && method_exists($this->resource, 'getAttributes')) {
                    return [
                        'id'            => $this->resource->id,
                        'name'          => $this->resource->name,
                        'email'         => $this->resource->email,
                        'address'       => $this->resource->address,
                        'house_number'  => $this->resource->house_number,
                        'phone_number'  => $this->resource->phone_number,
                        'city'          => $this->resource->city,
                        'roles'         => $this->resource->roles,
                    ];
                }

                // Kalau datanya berupa collection (index)
                return $this->resource;
            }),
        ];
    }
}
