<?php

namespace App\Support;

class AppFavourites {
    /**
     * Merge a favourite delta into the legacy app_favourites string.
     * Format: abstractIds|sectionIds (comma-separated lists).
     *
     * @param string $current
     * @param string $type 'abstract' or 'section'
     * @param string $id
     * @param bool $favorite
     * @return string
     */
    public static function merge( $current, $type, $id, $favorite ) {
        $id = trim( (string) $id );
        if ( $id === '' ) {
            return self::normalize( $current );
        }

        $parts = self::parse( $current );
        $bucket = $type === 'abstract' ? 'abstractIds' : 'sectionIds';

        if ( $favorite ) {
            if ( ! in_array( $id, $parts[ $bucket ], true ) ) {
                $parts[ $bucket ][] = $id;
            }
        } else {
            $parts[ $bucket ] = array_values( array_filter(
                $parts[ $bucket ],
                function ( $existingId ) use ( $id ) {
                    return $existingId !== $id;
                }
            ) );
        }

        return self::serialize( $parts );
    }

    /**
     * @param string|null $value
     * @return array{abstractIds: string[], sectionIds: string[]}
     */
    public static function parse( $value ) {
        if ( $value === null || $value === '' ) {
            return [
                'abstractIds' => [],
                'sectionIds'  => [],
            ];
        }

        $segments = explode( '|', (string) $value, 2 );
        $abstractPart = $segments[0] ?? '';
        $sectionPart = $segments[1] ?? '';

        return [
            'abstractIds' => self::parseIds( $abstractPart ),
            'sectionIds'  => self::parseIds( $sectionPart ),
        ];
    }

    /**
     * @param array{abstractIds: string[], sectionIds: string[]} $parts
     * @return string
     */
    public static function serialize( array $parts ) {
        return implode( ',', $parts['abstractIds'] ) . '|' . implode( ',', $parts['sectionIds'] );
    }

    /**
     * @param string|null $value
     * @return string
     */
    public static function normalize( $value ) {
        return self::serialize( self::parse( $value ) );
    }

    /**
     * @param string $part
     * @return string[]
     */
    private static function parseIds( $part ) {
        if ( $part === '' ) {
            return [];
        }

        $ids = [];
        foreach ( explode( ',', $part ) as $id ) {
            $trimmed = trim( $id );
            if ( $trimmed !== '' && ! in_array( $trimmed, $ids, true ) ) {
                $ids[] = $trimmed;
            }
        }

        return $ids;
    }
}
