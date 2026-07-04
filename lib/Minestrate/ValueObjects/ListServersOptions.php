<?php

declare(strict_types=1);

namespace Minestrate\ValueObjects;

use InvalidArgumentException;

readonly class ListServersOptions
{
    /**
     * @param array<string, string>|null $labels
     */
    public function __construct(
        public ?int $limit = null,
        public ?int $offset = null,
        public ?array $labels = null,
    ) {
        if ($this->limit !== null && ($this->limit < 1 || $this->limit > 200)) {
            throw new InvalidArgumentException('Limit must be between 1 and 200');
        }
        if ($this->offset !== null && $this->offset < 0) {
            throw new InvalidArgumentException('Offset must be non-negative');
        }
    }

    /**
     * @return array<string, string|string[]>
     */
    public function toQueryParams(): array
    {
        $params = [];

        if ($this->limit !== null) {
            $params['limit'] = (string) $this->limit;
        }
        if ($this->offset !== null) {
            $params['offset'] = (string) $this->offset;
        }
        if ($this->labels !== null) {
            $params['label'] = [];
            foreach ($this->labels as $key => $value) {
                $params['label'][] = "$key:$value";
            }
        }

        return $params;
    }
}
