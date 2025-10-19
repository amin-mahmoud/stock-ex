<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted'             => 'must accept :attribute.',
    'active_url'           => ':attribute Not a valid link.',
    'after'                => 'it must :attribute be a later date :date.',
    'after_or_equal'       => ':attribute Must be a date later than or the same as the date :date.',
    'alpha'                => 'It should not contain :attribute only on letters.',
    'alpha_dash'           => 'It should not contain :attribute Except for letters, numbers and strokes.',
    'alpha_num'            => 'must contain :attribute Only letters and numbers.',
    'array'                => 'must be :attribute array.',
    'before'               => 'it should :attribute to be a date prior to the date :date.',
    'before_or_equal'      => ':attribute It must be a date before or the same as the date :date.',
    'between'              => [
        'numeric' => 'It must be valuable :attribute between :min and :max.',
        'file'    => 'The size of the file should be :attribute between :min and:max kb.',
        'string'  => 'The file size must be the number of text characters :attribute between :min and :max.',
        'array'   => 'must contain :attribute on a number of items in between :min and :max.',
    ],
    'boolean'              => 'It must be valuable :attribute As for true or false .',
    'confirmed'            => 'The confirmation field does not match the field :attribute.',
    'date'                 => ':attribute Not a valid date.',
    'date_equals'          => 'must be :attribute corresponding to the date :date.',
    'date_format'          => 'non-compatible :attribute with fig :format.',
    'different'            => 'The two fields should be :attribute and :other different.',
    'digits'               => 'must contain :attribute on :digits number(s)..',
    'digits_between'       => 'must contain :attribute between :min and :max number(s). .',
    'dimensions'           => 'the :attribute Contains invalid image dimensions.',
    'distinct'             => 'for the field :attribute Duplicate value.',
    'email'                => 'must be :attribute Correctly structured email address.',
    'ends_with'            => 'must be done :attribute with one of the following values: :values',
    'exists'               => 'specified value :attribute not available.',
    'file'                 => 'the :attribute It must be a file.',
    'filled'               => ':attribute Mandatory.',
    'gt'                   => [
            'numeric' => 'It must be valuable :attribute bigger :value.',
        'file'    => 'The size of the file should be :attribute greater than :value kb.',
        'string'  => 'It must be the length of the text :attribute more than :value Letters/letter.',
        'array'   => 'must contain :attribute on more than :value items/item.',
    ],
    'gte'                  => [
        'numeric' => 'It must be valuable :attribute equal to or greater than :value.',
        'file'    => 'The size of the file should be :attribute at least :value kb.',
        'string'  => 'It should be the length of the text :attribute at least :value Letters/letter.',
        'array'   => 'must contain :attribute at least on :value item(s)..',
    ],
    'image'                => 'must be :attribute picture.',
    'in'                   => ':attribute unavailable.',
    'in_array'             => ':attribute not found in :other.',
    'integer'              => 'must be :attribute an integer.',
    'ip'                   => 'must be :attribute address IP integer.',
    'ipv4'                 => 'must be :attribute address IPv4 integer.',
    'ipv6'                 => 'must be :attribute address IPv6 integer.',
    'json'                 => 'must be :attribute type of text JSON.',
    'lt'                   => [
        'numeric' => 'It must be valuable :attribute Younger than :value.',
        'file'    => 'The size of the file should be :attribute Younger than :value kb.',
        'string'  => 'It must be the length of the text :attribute less than :value Letters/letter.',
        'array'   => 'must contain :attribute on less than :value items/item.',
    ],
    'lte'                  => [
        'numeric' => 'It must be valuable :attribute equal to or less than :value.',
        'file'    => 'It should not exceed the file size :attribute :value kb.',
        'string'  => 'It should not exceed the length of the text :attribute :value Letters/letter.',
            'array'   => 'It should not contain :attribute on more than :value items/item.',
    ],
    'max'                  => [
        'numeric' => 'It must be valuable :attribute equal to or less than :max.',
        'file'    => 'It should not exceed the file size :attribute :max kb.',
        'string'  => 'It should not exceed the length of the text :attribute :max Letters/letter.',
        'array'   => 'It should not contain :attribute on more than :max items/item.',
    ],
    'mimes'                => 'It must be a file of type : :values.',
    'mimetypes'            => 'It must be a file of type : :values.',
    'min'                  => [
        'numeric' => 'It must be valuable :attribute equal to or greater than :min.',
        'file'    => 'The size of the file should be :attribute at least :min kb.',
        'string'  => 'It should be the length of the text :attribute at least :min Letters/letter.',
        'array'   => 'must contain :attribute at least on :min item(s)..',
    ],
    'multiple_of'          => 'The value must be a multiple of :value',
    'not_in'               => 'Element :attribute incorrect.',
    'not_regex'            => 'Formula :attribute incorrect.',
    'numeric'              => 'it must :attribute to be a number.',
    'password'             => 'password incorrect.',
    'present'              => 'must submit :attribute.',
    'regex'                => 'Formula :attribute .incorrect.',
    'required'             => ':attribute required.',
    'required_if'          => ':attribute Required if :other equal :value.',
    'required_unless'      => ':attribute Required if it is not :other يساوي :values.',
    'required_with'        => ':attribute Required if available :values.',
    'required_with_all'    => ':attribute Required if available :values.',
    'required_without'     => ':attribute Required if not available :values.',
    'required_without_all' => ':attribute Required if not available :values.',
    'same'                 => 'must match :attribute with :other.',
    'size'                 => [
        'numeric' => 'It must be valuable :attribute equal to :size.',
        'file'    => 'The size of the file should be :attribute :size kb.',
        'string'  => 'must contain text :attribute on :size letters/letter exactly.',
        'array'   => 'must contain :attribute on :size Exact item(s)..',
    ],
    'starts_with'          => 'He must start :attribute with one of the following values: :values',
    'string'               => 'must be :attribute text.',
    'timezone'             => 'must be :attribute Valid date range.',
    'unique'               => 'value :attribute used by.',
    'uploaded'             => 'Failed to load the :attribute.',
    'url'                  => 'link format :attribute Incorrect.',
    'uuid'                 => ':attribute It must be in the form of UUID intact.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

];
