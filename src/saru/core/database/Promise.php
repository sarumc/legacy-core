<?php

/*
 *      _______  _______  ______    __   __
 *     |       ||   _   ||    _ |  |  | |  |
 *     |  _____||  |_|  ||   | ||  |  | |  |
 *     | |_____ |       ||   |_||_ |  |_|  |
 *     |_____  ||       ||    __  ||       |
 *      _____| ||   _   ||   |  | ||       |
 *     |_______||__| |__||___|  |_||_______|
 *
 * Project made by SaruTeam for PocketMine-MP servers
 * License: GNU Lesser General Public License v3.0 or later
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 */

declare(strict_types=1);

namespace saru\core\database;

use function count;
use function ksort;

class Promise
{
    private string $state = 'pending';
    private mixed $value;
    private mixed $reason;
    private array $onFulfilledCallbacks = [];
    private array $onRejectedCallbacks = [];

    public function __construct(callable $executor)
    {
        try {
            $executor([$this, 'resolve'], [$this, 'reject']);
        } catch (\Throwable $e) {
            $this->reject($e);
        }
    }

    public static function staticResolve(mixed $value = null): self
    {
        return new self(function (callable $resolve, callable $reject) use ($value) {
            $resolve($value);
        });
    }

    public static function staticReject(mixed $reason): self
    {
        return new self(function (callable $resolve, callable $reject) use ($reason) {
            $reject($reason);
        });
    }

    public static function all(array $promises): Promise
    {
        return new self(function ($resolve, $reject) use ($promises) {
            $results = [];
            $remaining = count($promises);
            if ($remaining === 0) {
                $resolve($results);
                return;
            }

            foreach ($promises as $key => $promise) {
                $promise->then(function ($value) use (&$results, &$remaining, $key, $resolve) {
                    $results[$key] = $value;
                    $remaining--;
                    if ($remaining === 0) {
                        ksort($results);
                        $resolve($results);
                    }
                }, function ($reason) use ($reject) {
                    $reject($reason);
                });
            }
        });
    }

    public function then(callable $onFulfilled): self
    {
        return new self(function ($resolve, $reject) use ($onFulfilled) {
            $callback = function ($value) use ($onFulfilled, $resolve, $reject) {
                try {
                    $result = $onFulfilled($value);
                    if ($result instanceof self) {
                        $result->then($resolve)->catch($reject);
                    } else {
                        $resolve($result);
                    }
                } catch (\Throwable $e) {
                    $reject($e);
                }
            };

            if ($this->state === 'fulfilled') {
                $callback($this->value);
            } elseif ($this->state === 'pending') {
                $this->onFulfilledCallbacks[] = $callback;
            }
        });
    }

    public function catch(callable $onRejected): self
    {
        return new self(function ($resolve, $reject) use ($onRejected) {
            $callback = function ($reason) use ($onRejected, $resolve, $reject) {
                try {
                    $result = $onRejected($reason);
                    if ($result instanceof self) {
                        $result->then($resolve)->catch($reject);
                    } else {
                        $resolve($result);
                    }
                } catch (\Throwable $e) {
                    $reject($e);
                }
            };

            if ($this->state === 'rejected') {
                $callback($this->reason);
            } elseif ($this->state === 'pending') {
                $this->onRejectedCallbacks[] = $callback;
            }
        });
    }

    public function resolve($value): void
    {
        if ($this->state !== 'pending') {
            return;
        }
        $this->state = 'fulfilled';
        $this->value = $value;

        foreach ($this->onFulfilledCallbacks as $callback) {
            $callback($value);
        }
        $this->onFulfilledCallbacks = [];
    }

    public function reject($reason): void
    {
        if ($this->state !== 'pending') {
            return;
        }
        $this->state = 'rejected';
        $this->reason = $reason;

        foreach ($this->onRejectedCallbacks as $callback) {
            $callback($reason);
        }
        $this->onRejectedCallbacks = [];
    }
}
