<?php

declare(strict_types=1);

/*
 * Copyright (C) 2013 Mailgun
 *
 * This software may be modified and distributed under the terms
 * of the MIT license. See the LICENSE file for details.
 */

namespace Mailgun\Tests\Model\Event;

use Mailgun\Model\Event\Event;
use Mailgun\Tests\Model\BaseModel;

class EventTest extends BaseModel
{
    /**
     * @param mixed $userVariables
     */
    private function createEvent($userVariables = null, bool $withUserVariables = true): Event
    {
        $data = [
            'event' => 'accepted',
            'id' => 'czsjqFATSlC3QtAK-C80nw',
            'timestamp' => 1376325780.160809,
        ];

        if ($withUserVariables) {
            $data['user-variables'] = $userVariables;
        }

        return Event::create($data);
    }

    public function testUserVariables()
    {
        $event = $this->createEvent(['foo' => 'bar', 'baz' => 1]);

        $this->assertSame(['foo' => 'bar', 'baz' => 1], $event->getUserVariables());
        $this->assertSame(['foo' => 'bar', 'baz' => 1], $event->getRawUserVariables());
    }

    public function testUserVariablesAsDiagnosticString()
    {
        $diagnostic = 'Could not load user-variables. They were either truncated or invalid JSON';
        $event = $this->createEvent($diagnostic);

        $this->assertSame([], $event->getUserVariables());
        $this->assertSame($diagnostic, $event->getRawUserVariables());
    }

    public function testUserVariablesMissing()
    {
        $event = $this->createEvent(null, false);

        $this->assertSame([], $event->getUserVariables());
        $this->assertNull($event->getRawUserVariables());
    }

    public function testUserVariablesNull()
    {
        $event = $this->createEvent(null);

        $this->assertSame([], $event->getUserVariables());
        $this->assertNull($event->getRawUserVariables());
    }
}
