<?php

namespace App\Mcp\Servers;

use App\Mcp\Tools\AddExpenseTool;
use App\Mcp\Tools\UpdateExpenseTool;
use Laravel\Mcp\Server;

class ExpenseServer extends Server
{
    /**
     * The MCP server's name.
     */
    protected string $name = 'Expense Server';

    /**
     * The MCP server's version.
     */
    protected string $version = '0.0.1';

    /**
     * The MCP server's instructions for the LLM.
     */
    protected string $instructions = 'This server is used to manage expenses. We can use the tools to add expenses, edit expense, delete expense, view expenses and get the total expenses.';

    /**
     * The tools registered with this MCP server.
     *
     * @var array<int, class-string<\Laravel\Mcp\Server\Tool>>
     */
    protected array $tools = [
        AddExpenseTool::class,
        UpdateExpenseTool::class,
    ];

    /**
     * The resources registered with this MCP server.
     *
     * @var array<int, class-string<\Laravel\Mcp\Server\Resource>>
     */
    protected array $resources = [
        //
    ];

    /**
     * The prompts registered with this MCP server.
     *
     * @var array<int, class-string<\Laravel\Mcp\Server\Prompt>>
     */
    protected array $prompts = [
        //
    ];
}
