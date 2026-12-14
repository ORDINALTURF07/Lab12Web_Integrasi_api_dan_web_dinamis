<?php
class Form
{
    private $fields = [];
    private $values = [];
    private $errors = [];
    private $action;
    private $submit;
    private $cancelUrl;

    public function __construct($action = "", $submit = "Submit Form", $cancelUrl = null)
    {
        $this->action = $action;
        $this->submit = $submit;
        $this->cancelUrl = $cancelUrl;
    }

    /**
     * $attrs: required, placeholder, default, rows, maxlength, min, max
     */
    public function addField($name, $label, $type = "text", $options = [], $attrs = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox",
                    "password", "date", "email", "number"];
        if (!in_array($type, $allowed, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label, "type" => $type,
            "options" => $options, "attrs" => $attrs,
        ];
    }

    public function setValues(array $values)
    {
        $this->values = $values;
    }

    public function setErrors(array $errors)
    {
        $this->errors = $errors;
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function attrString(array $attrs, array $keys)
    {
        $out = "";
        foreach ($keys as $k) {
            if (isset($attrs[$k]) && $attrs[$k] !== "") {
                $out .= " " . $k . '="' . $this->e($attrs[$k]) . '"';
            }
        }
        return $out;
    }

    private function valueOf($field)
    {
        $name = $field["name"];
        if (array_key_exists($name, $this->values)) return $this->values[$name];
        return $field["attrs"]["default"] ?? ($field["type"] === "checkbox" ? [] : "");
    }

    private function renderControl($field)
    {
        $name  = $this->e($field["name"]);
        $attrs = $field["attrs"];
        $val   = $this->valueOf($field);
        $req   = !empty($attrs["required"]) ? " required" : "";
        $common = $this->attrString($attrs, ["placeholder", "maxlength", "min", "max"]);

        switch ($field["type"]) {
            case "textarea":
                $rows = (int)($attrs["rows"] ?? 4);
                return '<textarea name="' . $name . '" rows="' . $rows . '"'
                    . $common . $req . '>' . $this->e($val) . '</textarea>';

            case "select":
                $html = '<select name="' . $name . '"' . $req . '>';
                if (isset($attrs["placeholder"])) {
                    $html .= '<option value="">' . $this->e($attrs["placeholder"]) . '</option>';
                }
                foreach ($field["options"] as $v => $label) {
                    $sel = ((string)$v === (string)$val) ? " selected" : "";
                    $html .= '<option value="' . $this->e($v) . '"' . $sel . '>'
                        . $this->e($label) . '</option>';
                }
                return $html . '</select>';

            case "radio":
                $html = '<div class="choice-group">';
                foreach ($field["options"] as $v => $label) {
                    $chk = ((string)$v === (string)$val) ? " checked" : "";
                    $html .= '<label class="choice"><input type="radio" name="' . $name
                        . '" value="' . $this->e($v) . '"' . $chk . $req . '> '
                        . $this->e($label) . '</label>';
                }
                return $html . '</div>';

            case "checkbox":
                $html = '<div class="choice-group">';
                $selected = array_map("strval", (array)$val);
                foreach ($field["options"] as $v => $label) {
                    $chk = in_array((string)$v, $selected, true) ? " checked" : "";
                    $html .= '<label class="choice"><input type="checkbox" name="' . $name
                        . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                        . $this->e($label) . '</label>';
                }
                return $html . '</div>';

            case "password":
                // Password tidak pernah ditampilkan kembali.
                return '<input type="password" name="' . $name . '"' . $common . $req . '>';

            default: // text, date, email, number
                return '<input type="' . $field["type"] . '" name="' . $name . '" value="'
                    . $this->e(is_array($val) ? "" : $val) . '"' . $common . $req . '>';
        }
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST" class="form">';
        foreach ($this->fields as $field) {
            $err = $this->errors[$field["name"]] ?? "";
            echo '<div class="form-group' . ($err ? ' has-error' : '') . '">';
            echo '<label>' . $this->e($field["label"]);
            if (!empty($field["attrs"]["required"])) echo ' <span class="req" title="Wajib diisi">*</span>';
            echo '</label>';
            echo $this->renderControl($field);
            if ($err) echo '<small class="error-text">' . $this->e($err) . '</small>';
            echo '</div>';
        }
        echo '<div class="form-actions"><button type="submit" class="btn btn-primary">'
            . $this->e($this->submit) . '</button>';
        if ($this->cancelUrl) {
            echo ' <a class="btn btn-light" href="' . $this->e($this->cancelUrl) . '">Batal</a>';
        }
        echo '</div></form>';
    }
}
