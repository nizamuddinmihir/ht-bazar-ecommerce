<?php

namespace Modules\Section\Repositories;

use App\Traits\ReturnFormatTrait;
use Modules\Section\Entities\Section;
use App\Repositories\Upload\UploadInterface;
use Illuminate\Support\Facades\Cache;

class SectionRepository implements SectionInterface
{

    use ReturnFormatTrait;

    protected $model, $upload;

    public function __construct(Section $model, UploadInterface $upload)
    {
        $this->model = $model;
        $this->upload = $upload;
    }

    public function getFind($type)
    {
        return Section::select('type', 'key', 'value')->where('type', $type)->pluck('value', 'key')->toArray();
    }

    public function update($request)
    {
        try {

            $ignore    = ['_token', '_method', 'type'];

            foreach ($request->except($ignore) as $key => $value) {

                if ($key == 'name' && is_array($value)) continue;

                $section = $this->model::firstOrNew(['type' => $request->type, 'key' => $key]);

                if ($request->hasFile($key)) {
                    $section->value = $this->upload->uploadImage($value, path: 'section/', old_upload_id: $section->value);
                } else {
                    $section->value = $value;
                }

                $section->save();
            }

            Cache::forget('sections');

            return $this->responseWithSuccess(___('alert.successfully_updated'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }
}
