<?php
declare(strict_types=1);

namespace Grotta\Concierge;

/**
 * The structured reply every provider must return. Kept to the common subset of JSON Schema that provider
 * structured-output features accept (no min/max or length constraints: those are enforced by ResponseValidator).
 */
final class ResponseSchema
{
    public const INTENTS = ['greet', 'clarify', 'recommend', 'compare', 'itinerary', 'explain_price', 'unknown', 'prepare_inquiry', 'decline'];

    public static function definition(): array
    {
        $nullableInt = ['anyOf' => [['type' => 'integer'], ['type' => 'null']]];
        $nullableStr = ['anyOf' => [['type' => 'string'], ['type' => 'null']]];
        $strList = ['type' => 'array', 'items' => ['type' => 'string']];
        return [
            'type' => 'object',
            'additionalProperties' => false,
            'required' => ['intent', 'message', 'experience_ids', 'journey_id', 'ask', 'unknown_topics', 'state_update', 'offer_plan_add', 'ready_for_inquiry'],
            'properties' => [
                'intent' => ['type' => 'string', 'enum' => self::INTENTS],
                'message' => ['type' => 'string'],
                'experience_ids' => $strList,
                'journey_id' => $nullableStr,
                'ask' => $nullableStr,
                'unknown_topics' => $strList,
                'state_update' => [
                    'type' => 'object',
                    'additionalProperties' => false,
                    'required' => ['interests', 'adults', 'children', 'time'],
                    'properties' => ['interests' => $strList, 'adults' => $nullableInt, 'children' => $nullableInt, 'time' => $nullableStr],
                ],
                'offer_plan_add' => $strList,
                'ready_for_inquiry' => ['type' => 'boolean'],
            ],
        ];
    }
}
