<?php

namespace Humweb\Table\Fields;

use Carbon\Carbon;

class Date extends Field
{
    public string $component = 'date-field';

    public string $dateFormat = 'Y-m-d';

    /**
     * @return $this
     */
    public function dateFormat(string $format): static
    {
        $this->dateFormat = $format;

        return $this;
    }

    /**
     * Format the value, leaving an empty one empty: `Carbon::parse(null)` is "now", so a column with
     * no date (an unfinished test's `finished_at`) showed the day the table was viewed.
     *
     * @return string|null
     */
    public function transform($value)
    {
        if ($value === null || $value === '') {
            return null;
        }

        return Carbon::parse($value)->format($this->dateFormat);
    }
}
