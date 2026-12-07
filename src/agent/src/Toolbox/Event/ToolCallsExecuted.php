<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\AI\Agent\Toolbox\Event;

use Symfony\AI\Agent\Exception\LogicException;
use Symfony\AI\Agent\Toolbox\ToolResult;
use Symfony\AI\Platform\Result\ResultInterface;
use Symfony\AI\Platform\Result\ToolCall;

/**
 * @author Christopher Hertel <mail@christopher-hertel.de>
 */
final class ToolCallsExecuted
{
    private ResultInterface $result;

    /**
     * @param ToolResult[]   $toolResults      the results of the tool calls that ran
     * @param list<ToolCall> $pendingToolCalls the tool calls of the round left waiting for input
     */
    public function __construct(
        private readonly array $toolResults,
        private readonly array $pendingToolCalls = [],
    ) {
    }

    public function hasResult(): bool
    {
        return isset($this->result);
    }

    /**
     * @throws LogicException when tool calls of the round wait for input, since they would be left unanswered
     */
    public function setResult(ResultInterface $result): void
    {
        if ([] !== $this->pendingToolCalls) {
            throw new LogicException(\sprintf('Cannot set a result while tool calls wait for input: "%s".', implode('", "', array_map(static fn (ToolCall $toolCall): string => $toolCall->getName(), $this->pendingToolCalls))));
        }

        $this->result = $result;
    }

    public function getResult(): ResultInterface
    {
        return $this->result;
    }

    /**
     * @return ToolResult[]
     */
    public function getToolResults(): array
    {
        return $this->toolResults;
    }

    /**
     * @return list<ToolCall>
     */
    public function getPendingToolCalls(): array
    {
        return $this->pendingToolCalls;
    }
}
