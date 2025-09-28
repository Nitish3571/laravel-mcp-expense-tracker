<?php

namespace App\Mcp\Tools;

use App\Models\Expense;
use Illuminate\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Tool;

class AddExpenseTool extends Tool
{
    /**
     * The tool's description.
     */
    protected string $description = 'Add an expense to the database. It takes description, amount and date. ';

    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'description' => 'required|string',
            'amount' => 'required|numeric',
            'created_at' => 'required|string',
        ]);

        info("Added Expense: ", [$validated]);
        $expense = Expense::create($validated);
        return Response::text("This expense has been added successfully. New expense id is {$expense->id} and amount is {$expense->amount} also description is {$expense->description} and date is {$expense->created_at}.");
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, \Illuminate\JsonSchema\JsonSchema>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'description' => $schema->string()->description('A description of the expense.')
            ->required(),
            'amount' => $schema->number()->description('The amount of the expense.')
            ->required(),
            'created_at' => $schema->string()->description('The date of the expense.')
            ->required(),
        ];
    }
}
