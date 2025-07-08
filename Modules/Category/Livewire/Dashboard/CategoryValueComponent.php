<?php

namespace Modules\Category\Livewire\Dashboard;

use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Modules\Category\Entities\CategoryValue;
use Modules\Apps\Traits\HasPermissions;

class CategoryValueComponent extends Component
{
    use WithFileUploads, HasPermissions;

    public $icon;
    public $editIcon;

    public $categoryId;
    public $value = [];
    public $editValueId;
    public $editValue = [];
    public $editmode = false;

    public function mount($categoryId)
    {
        $this->categoryId = $categoryId;
        $this->initializeTranslations();
        $this->mountHasPermissions();
    }

    protected function initializeTranslations()
    {
        foreach (config('translatable.locales') as $locale) {
            if (empty($this->value[$locale])) {
                $this->value[$locale] = '';
            }
            if (empty($this->editValue[$locale])) {
                $this->editValue[$locale] = '';
            }
        }
    }
    public function saveValue()
    {
        $rules = [];
        foreach (config('translatable.locales') as $locale) {
            $rules["value.$locale"] = 'required|string|max:255';
        }
        $rules['icon'] = 'nullable|mimes:svg|max:2048';

        $this->validate($rules);
        $categoryValue = CategoryValue::create([
            'category_id' => $this->categoryId,
            'value' => $this->value,
        ]);

        if ($this->icon) {
            $categoryValue->addMedia($this->icon)
                ->toMediaCollection('icon');
        }

        $this->reset(['value']);
        $this->initializeTranslations();
        $this->forceRender();
        session()->flash('message', 'Value saved successfully!');
    }

    public function forceRender()
    {
        // This is just a method to force Livewire to re-render the component
        // It doesn't need to do anything
    }

    public function getListeners()
    {
        return [
            'delete-item' => 'deleteValue'
        ];
    }

    public function resetEdit()
    {
        $this->reset(['editValueId', 'editValue']);
        $this->initializeTranslations();
    }

    public function editValueClick($id)
    {
        $this->editmode = true;
        $value = CategoryValue::findOrFail($id);
        $this->editValueId = $id;
        foreach (config('translatable.locales') as $locale) {
            $this->editValue[$locale] = $value->getTranslation('value', $locale, false);
        }
        $this->editIcon = $value->getFirstMediaUrl('icon');
    }

    public function updateValue()
    {
        $this->validate([
            'editValue.*' => 'required|string|max:255',
            'editIcon' => 'nullable|mimes:svg|max:2048',
        ]);

        $value = CategoryValue::findOrFail($this->editValueId);

        foreach (config('translatable.locales') as $locale) {
            $value->setTranslation('value', $locale, $this->editValue[$locale]);
        }
        if ($this->editIcon && is_object($this->editIcon)) {
            $value->clearMediaCollection('icon'); // حذف الأيقونة القديمة
            $value->addMedia($this->editIcon)->toMediaCollection('icon');
        }

        $value->save();
        $this->resetEdit();
    }

    public function deleteValue($id)
    {
        $value = CategoryValue::findOrFail($id);
        $value->delete();
        session()->flash('message', 'Value deleted successfully!');
    }

    public function render()
    {
        $values = CategoryValue::where('category_id', $this->categoryId)->get();
        return view('category::livewire.dashboard.category-value', compact('values'));
    }
}
