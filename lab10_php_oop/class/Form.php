<?php
/**
 * Class Form - membangun form HTML secara dinamis.
 * Tipe field: text, password, textarea, select, radio, checkbox, date, number, email.
 */
class Form
{
    private $fields = [];
    private $errors = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * @param string $name    atribut name
     * @param string $label   label field
     * @param string $type    tipe field
     * @param array  $options pilihan untuk select/radio/checkbox (value => label)
     * @param array  $extra   ['required' => bool, 'value' => mixed]
     */
    public function addField($name, $label, $type = "text", $options = [], $extra = [])
    {
        $allowed = [
            "text",
            "textarea",
            "select",
            "radio",
            "checkbox",
            "password",
            "date",
            "number",
            "email",
        ];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }
        $this->fields[] = [
            "name"     => $name,
            "label"    => $label,
            "type"     => $type,
            "options"  => $options,
            "required" => !empty($extra["required"]),
            "value"    => $extra["value"] ?? "",
        ];
    }

    public function setErrors(array $errors)
    {
        $this->errors = $errors;
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';

        if (!empty($this->errors)) {
            echo '<div class="alert alert-error"><ul>';
            foreach ($this->errors as $err) {
                echo '<li>' . $this->e($err) . '</li>';
            }
            echo '</ul></div>';
        }

        echo '<table class="form-table">';
        foreach ($this->fields as $field) {
            $name  = $this->e($field["name"]);
            $value = $field["value"];
            $req   = $field["required"] ? ' required' : '';

            echo '<tr><td><label>' . $this->e($field["label"])
               . ($field["required"] ? ' <span class="req">*</span>' : '')
               . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . '>'
                       . $this->e($value) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$value) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                           . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$value) ? ' checked' : '';
                        echo '<label><input type="radio" name="' . $name
                           . '" value="' . $this->e($v) . '"' . $chk . $req . '> '
                           . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $checked = is_array($value) ? $value : [];
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, array_map('strval', $checked), true) ? ' checked' : '';
                        echo '<label><input type="checkbox" name="' . $name
                           . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                           . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;

                default: // text, date, number, email
                    echo '<input type="' . $this->e($field["type"]) . '" name="' . $name
                       . '" value="' . $this->e($value) . '"' . $req . '>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit">'
           . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
