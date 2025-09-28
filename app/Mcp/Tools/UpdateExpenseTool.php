<?php

namespace App\Mcp\Tools;

use App\Models\Expense;
use Illuminate\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Tool;

class UpdateExpenseTool extends Tool
{
    /**
     * The tool's description.
     */
    protected string $description = 'Update an existing expense in the database. It takes id, description, amount and date. ';


    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'id' => 'required|integer|exists:expenses,id',
            'description' => 'sometimes|string',
            'amount' => 'sometimes|numeric',
            'created_at' => 'sometimes|string',
        ]);

        info("Updated Expense: ", [$validated]);

        $expense = Expense::where('id', $validated['id'])->first();

        info("Expense Found: ", [$expense]);
        if ($expense) {
            $expense->update($validated);
        }

        if ($expense) {
            return Response::text("This expense has been updated successfully. Updated expense id is {$expense->id} and amount is {$expense->amount} also description is {$expense->description} and date is {$expense->created_at}.");
        } else {
            return Response::text("Expense not found or no matching fields to update.");
        }
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, \Illuminate\JsonSchema\JsonSchema>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'id' => $schema->integer()->description('The ID of the expense to update.')->required(),
            'description' => $schema->string()->description('A description of the expense.'),
            'amount' => $schema->number()->description('The amount of the expense.'),
            'created_at' => $schema->string()->description('The date of the expense.'),
        ];
    }
}
