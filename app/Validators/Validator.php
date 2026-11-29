<?php

declare(strict_types=1);

namespace App\Validators;

final class Validator
{
    private array $errors = [];
    private array $validated = [];

    public function __construct(private readonly array $data)
    {
    }

    public function validate(array $rules): self
    {
        foreach ($rules as $field => $ruleString) {
            $value = $this->data[$field] ?? null;
            $fieldRules = explode('|', (string) $ruleString);
            $required = in_array('required', $fieldRules, true);
            $isEmpty = $value === null || (is_string($value) && trim($value) === '');

            if (!$required && $isEmpty) {
                $this->validated[$field] = null;
                continue;
            }

            if ($required && $isEmpty) {
                $this->errors[$field] = 'Kolom ' . $this->label($field) . ' wajib diisi.';
                continue;
            }

            $normalized = is_string($value) ? trim($value) : $value;
            $failed = false;

            foreach ($fieldRules as $rule) {
                if ($rule === '' || $rule === 'required' || $rule === 'nullable') {
                    continue;
                }

                [$name, $parameter] = array_pad(explode(':', $rule, 2), 2, null);

                switch ($name) {
                    case 'email':
                        if (filter_var($normalized, FILTER_VALIDATE_EMAIL) === false) {
                            $this->errors[$field] = 'Format ' . $this->label($field) . ' tidak valid.';
                            $failed = true;
                        }
                        break;

                    case 'integer':
                        if (filter_var($normalized, FILTER_VALIDATE_INT) === false) {
                            $this->errors[$field] = 'Kolom ' . $this->label($field) . ' harus berupa bilangan bulat.';
                            $failed = true;
                        } else {
                            $normalized = (int) $normalized;
                        }
                        break;

                    case 'numeric':
                        if (!is_numeric($normalized)) {
                            $this->errors[$field] = 'Kolom ' . $this->label($field) . ' harus berupa angka.';
                            $failed = true;
                        } else {
                            $normalized = (float) $normalized;
                        }
                        break;

                    case 'string':
                        $normalized = (string) $normalized;
                        break;

                    case 'min':
                        if (is_numeric($normalized) && !is_string($normalized)) {
                            if ((float) $normalized < (float) $parameter) {
                                $this->errors[$field] = 'Nilai ' . $this->label($field) . ' minimal ' . $parameter . '.';
                                $failed = true;
                            }
                        } elseif (mb_strlen((string) $normalized) < (int) $parameter) {
                            $this->errors[$field] = 'Kolom ' . $this->label($field) . ' minimal ' . $parameter . ' karakter.';
                            $failed = true;
                        }
                        break;

                    case 'max':
                        if (is_numeric($normalized) && !is_string($normalized)) {
                            if ((float) $normalized > (float) $parameter) {
                                $this->errors[$field] = 'Nilai ' . $this->label($field) . ' maksimal ' . $parameter . '.';
                                $failed = true;
                            }
                        } elseif (mb_strlen((string) $normalized) > (int) $parameter) {
                            $this->errors[$field] = 'Kolom ' . $this->label($field) . ' maksimal ' . $parameter . ' karakter.';
                            $failed = true;
                        }
                        break;

                    case 'in':
                        $allowed = explode(',', (string) $parameter);
                        if (!in_array((string) $normalized, $allowed, true)) {
                            $this->errors[$field] = 'Pilihan ' . $this->label($field) . ' tidak valid.';
                            $failed = true;
                        }
                        break;

                    case 'confirmed':
                        if ((string) $normalized !== (string) ($this->data[$field . '_confirmation'] ?? '')) {
                            $this->errors[$field] = 'Konfirmasi ' . $this->label($field) . ' tidak sesuai.';
                            $failed = true;
                        }
                        break;

                    case 'url':
                        if (filter_var($normalized, FILTER_VALIDATE_URL) === false
                            || !preg_match('#^https?://#i', (string) $normalized)) {
                            $this->errors[$field] = 'Format URL ' . $this->label($field) . ' tidak valid.';
                            $failed = true;
                        }
                        break;

                    case 'date':
                        if (strtotime((string) $normalized) === false) {
                            $this->errors[$field] = 'Format ' . $this->label($field) . ' tidak valid.';
                            $failed = true;
                        }
                        break;
                }

                if ($failed) {
                    break;
                }
            }

            if (!$failed && !isset($this->errors[$field])) {
                $this->validated[$field] = $normalized;
            }
        }

        return $this;
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): ?string
    {
        return $this->errors === [] ? null : (string) reset($this->errors);
    }

    public function validated(): array
    {
        return $this->validated;
    }

    private function label(string $field): string
    {
        return str_replace('_', ' ', $field);
    }
}
