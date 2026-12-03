<?php

declare(strict_types=1);

namespace ElliotJReed\AI\Utility;

use ElliotJReed\AI\Entity\Content;
use ElliotJReed\AI\Entity\ContentType;
use ElliotJReed\AI\Entity\ImageSourceType;

final class HistoryFormatter
{
    public static function toArray(Content $requestContent): array
    {
        return match ($requestContent->getType()) {
            ContentType::TEXT => [
                'type' => $requestContent->getType(),
                'text' => $requestContent->getText()
            ],
            ContentType::IMAGE => self::imageToArray($requestContent),
            ContentType::IMAGE_URL => [
                'type' => $requestContent->getType(),
                'image_url' => [
                    'url' => $requestContent->getSource()->getImageUrl()->getUrl(),
                    'detail' => $requestContent->getSource()->getImageUrl()->getDetail()->value
                ]
            ]
        };
    }

    private static function imageToArray(Content $requestContent): array
    {
        $source = $requestContent->getSource();

        return match ($source->getType()) {
            ImageSourceType::BASE64 => [
                'type' => $requestContent->getType(),
                'source' => [
                    'type' => $source->getType()->value,
                    'media_type' => $source->getMediaType()->value,
                    'data' => $source->getData()
                ]
            ],
            ImageSourceType::URL => [
                'type' => $requestContent->getType(),
                'source' => [
                    'type' => $source->getType()->value,
                    'url' => $source->getUrl()
                ]
            ]
        };
    }
}
