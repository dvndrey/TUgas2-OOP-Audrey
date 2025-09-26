<?php
// Abstract class (induk)
abstract class Field {
    protected string $name;
    protected string $label;
    protected mixed $value;

    public function __construct(string $name, string $label, mixed $value = "")
    {
        $this->name  = $name;
        $this->label = $label;
        $this->value = $value;
    }

    abstract public function render(): string;
}

// ====================
// TURUNAN FIELD
// ====================

// Input text / email
class TextField extends Field {
    private bool $required;

    public function __construct(string $name, string $label, string $value = "", bool $required = false)
    {
        parent::__construct($name, $label, $value);
        $this->required = $required;
    }

    public function render(): string
    {
        $req = $this->required ? "required" : "";
        return "
            <div class='mb-3'>
                <label class='form-label'>{$this->label}</label>
                <input type='text' name='{$this->name}' value='" . htmlspecialchars($this->value) . "' class='form-control' $req>
            </div>
        ";
    }
}

// Input password
class PasswordField extends Field {
    private bool $required;

    public function __construct(string $name, string $label, bool $required = false)
    {
        parent::__construct($name, $label);
        $this->required = $required;
    }

    public function render(): string
    {
        $req = $this->required ? "required" : "";
        return "
            <div class='mb-3'>
                <label class='form-label'>{$this->label}</label>
                <input type='password' name='{$this->name}' class='form-control' $req>
            </div>
        ";
    }
}

// Radio button
class RadioField extends Field {
    private array $choices;

    public function __construct(string $name, string $label, array $choices, string $value = "")
    {
        parent::__construct($name, $label, $value);
        $this->choices = $choices;
    }

    public function render(): string
    {
        $out = "<div class='mb-3'><label class='form-label'>{$this->label}</label><br>";
        foreach ($this->choices as $c) {
            $checked = ($c === $this->value) ? "checked" : "";
            $out .= "
                <div class='form-check form-check-inline'>
                    <input type='radio' class='form-check-input' name='{$this->name}' value='" . htmlspecialchars($c) . "' $checked>
                    <label class='form-check-label'>$c</label>
                </div>
            ";
        }
        return $out . "</div>";
    }
}

// Checkbox
class CheckboxField extends Field {
    private array $choices;

    public function __construct(string $name, string $label, array $choices, array $values = [])
    {
        parent::__construct($name, $label, $values);
        $this->choices = $choices;
    }

    public function render(): string
    {
        $out = "<div class='mb-3'><label class='form-label'>{$this->label}</label><br>";
        foreach ($this->choices as $c) {
            $checked = in_array($c, (array)$this->value) ? "checked" : "";
            $out .= "
                <div class='form-check form-check-inline'>
                    <input type='checkbox' class='form-check-input' name='{$this->name}[]' value='" . htmlspecialchars($c) . "' $checked>
                    <label class='form-check-label'>$c</label>
                </div>
            ";
        }
        return $out . "</div>";
    }
}

// Select dropdown
class SelectField extends Field {
    private array $choices;

    public function __construct(string $name, string $label, array $choices, string $selected = "")
    {
        parent::__construct($name, $label, $selected);
        $this->choices = $choices;
    }

    public function render(): string
    {
        $out = "<div class='mb-3'>
                    <label class='form-label'>{$this->label}</label>
                    <select name='{$this->name}' class='form-select'>";
        foreach ($this->choices as $val => $txt) {
            $sel = ($val == $this->value) ? "selected" : "";
            $out .= "<option value='" . htmlspecialchars($val) . "' $sel>" . htmlspecialchars($txt) . "</option>";
        }
        $out .= "</select></div>";
        return $out;
    }
}

// Textarea
class TextareaField extends Field {
    private bool $required;

    public function __construct(string $name, string $label, string $value = "", bool $required = false)
    {
        parent::__construct($name, $label, $value);
        $this->required = $required;
    }

    public function render(): string
    {
        $req = $this->required ? "required" : "";
        return "
            <div class='mb-3'>
                <label class='form-label'>{$this->label}</label>
                <textarea name='{$this->name}' class='form-control' $req>" . htmlspecialchars($this->value) . "</textarea>
            </div>
        ";
    }
}
