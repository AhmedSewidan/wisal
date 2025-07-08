<?php

namespace Modules\Area\Transformers\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class CountryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'code' => $this->iso2,
            'flag' => $this->getFlagEmoji( $this->iso2),
        ];
    }

    function getFlagEmoji(string $countryCode): string {
        $countryCode = strtoupper($countryCode);
        $emoji = '';
    
        foreach (str_split($countryCode) as $letter) {
            $emoji .= mb_chr(ord($letter) + 127397, 'UTF-8');
        }
    
        return $emoji;
    }
}
