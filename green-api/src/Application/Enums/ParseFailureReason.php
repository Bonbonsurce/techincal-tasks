<?php

namespace Src\Application\Enums;

enum ParseFailureReason: string
{
    case Unavailable = 'unavailable';
    case MarkupChanged = 'markup_changed';
    case EmptyResponse = 'empty_response';
    case Banned = 'banned';
    case NotImplemented = 'not_implemented';
    case Unknown = 'unknown';
}
