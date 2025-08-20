<?php

namespace App\Repositories\Widget;

use App\Models\Widget;
use App\Enums\WidgetType;
use App\Repositories\Upload\UploadInterface;
use App\Traits\ReturnFormatTrait;
use App\Repositories\Widget\WidgetInterface;

class WidgetRepository implements WidgetInterface
{

    use ReturnFormatTrait;

    protected $model, $upload;

    public function __construct(Widget $model, UploadInterface $upload)
    {
        $this->model    = $model;
        $this->upload   = $upload;
    }

    public function all(?int $paginate = null, ?bool $status = true, string $orderBy = 'id', string $sortBy = 'desc')
    {
        $query = $this->model::query();

        if ($status !== null) $query->where('status', $status);

        $query->orderBy($orderBy, $sortBy);

        return  $paginate != null ? $query->paginate($paginate) : $query->get();
    }

    public function get($id)
    {
        return $this->model::find($id);
    }

    public function store($request)
    {
        try {
            $widget             = new $this->model;
            $widget->title      = $request->title;
            $widget->type       = $request->type;
            $widget->position   = $request->position;
            $widget->status     = $request->status;
            $widget->data       = $this->handleFileUpload($request->fields, $request->type);
            $widget->settings   = $this->handleSettingsFileUpload($request->settings);
            $widget->save();

            return $this->responseWithSuccess(___('alert.successfully_added'));
        } catch (\Throwable $th) {
            return $this->responseWithError($th->getMessage());
        }
    }

    public function update($request)
    {
        try {
            $widget             = $this->model::findOrFail($request->id);
            $widget->title      = $request->title;
            $widget->type       = $request->type;
            $widget->position   = $request->position;
            $widget->status     = $request->status;
            $widget->data       = $this->handleFileUpload($request->fields, $request->type, $widget->data);
            $widget->settings   = $this->handleSettingsFileUpload($request->settings, $widget->settings);
            $widget->save();

            return $this->responseWithSuccess(___('alert.successfully_updated'));
        } catch (\Throwable $th) {
            return $this->responseWithError($th->getMessage());
        }
    }

    public function delete($id)
    {
        try {

            $widget  = $this->model::find($id);
            $widget->delete();

            return $this->responseWithSuccess(___('alert.successfully_deleted'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }

    private function handleFileUpload($requestFields, $widgetType, $currentFields = [])
    {
        $widgetType = WidgetType::from($widgetType);
        $fields     = $widgetType->fields();

        foreach ($fields as $field) {
            $type = $field['type'];

            $imgSizes = $field['img_sizes'] ?? []; // if image

            $name = $field['name'];

            if ($type != 'file') continue;

            if (!isset($requestFields[$name])) {
                $requestFields[$name] = $currentFields[$name] ?? null;
            }

            $inputKey = "fields.{$name}"; // blade replaces array keys like fields[image] => fields.image

            if (request()->hasFile($inputKey)) {
                $oldId = $currentFields[$name] ?? null;
                $requestFields[$name] = $this->upload->uploadImage(image: request()->file($inputKey), path: 'widget/', image_sizes: $imgSizes, old_upload_id: $oldId);
            }
        }

        return $requestFields;
    }

    private function handleSettingsFileUpload($requestFields, $currentFields = [])
    {
        if (!is_array($currentFields)) $currentFields = [];

        // Combine current + new, prioritizing $requestFields
        $requestFields = array_merge($currentFields, $requestFields);

        foreach ($requestFields as $key => $value) {
            $inputKey = "settings.{$key}";

            if (request()->hasFile($inputKey)) {
                $oldId = $currentFields[$key] ?? null;
                $requestFields[$key] = $this->upload->uploadImage(image: request()->file($inputKey), path: 'widget/', old_upload_id: $oldId);
            }
        }

        return $requestFields;
    }
}
