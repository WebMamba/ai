<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\AI\Agent\Toolbox;

use Symfony\AI\Agent\Toolbox\Source\SourceCollection;
use Symfony\AI\Platform\Result\ToolCall;

/**
 * @author Christopher Hertel <mail@christopher-hertel.de>
 */
final class ToolResult
{
    private bool $waitingForInput = false;

    public function __construct(
        private readonly ToolCall $toolCall,
        private readonly mixed $result,
        private readonly ?SourceCollection $sources = null,
    ) {
    }

    /**
     * The result of a tool call left unanswered, for the caller of the agent to answer.
     */
    public static function waitingForInput(ToolCall $toolCall): self
    {
        $result = new self($toolCall, null);
        $result->waitingForInput = true;

        return $result;
    }

    public function isWaitingForInput(): bool
    {
        return $this->waitingForInput;
    }

    public function getToolCall(): ToolCall
    {
        return $this->toolCall;
    }

    public function getResult(): mixed
    {
        return $this->result;
    }

    public function getSources(): ?SourceCollection
    {
        return $this->sources;
    }
}
