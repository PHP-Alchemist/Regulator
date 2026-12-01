<?php

namespace Ruler\Test;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Ruler\Value;

class ValueTest extends TestCase
{
    public function testObjectStringificationPreservesIdentityAndLegacyFormat()
    {
        $object = (object) ['price' => 49.95];
        $string = (string) new Value($object);

        $this->assertMatchesRegularExpression('/^[0-9a-f]{16}0000000000000000$/D', $string);
        $this->assertSame(spl_object_id($object), hexdec(substr($string, 0, 16)));
        $this->assertSame($string, (string) new Value($object));
        $this->assertNotSame($string, (string) new Value(clone $object));
    }

    public function testScalarStringificationRetainsSerializedValues()
    {
        $this->assertSame('s:5:"hello";', (string) new Value('hello'));
        $this->assertSame('i:42;', (string) new Value(42));
        $this->assertSame('b:0;', (string) new Value(false));
        $this->assertSame('N;', (string) new Value(null));
    }

    public function testConstructor()
    {
        $valueString = 'technologic';
        $value       = new Value($valueString);
        $this->assertEquals($valueString, $value->getValue());
    }

    #[DataProvider('getRelativeValues')]
    public function testGreaterThanEqualToAndLessThan($a, $b, $gt, $eq, $lt)
    {
        $valA = new Value($a);
        $valB = new Value($b);

        $this->assertEquals($gt, $valA->greaterThan($valB));
        $this->assertEquals($lt, $valA->lessThan($valB));
        $this->assertEquals($eq, $valA->equalTo($valB));
    }

    public static function getRelativeValues()
    {
        return [
            [1, 2,     false, false, true],
            [2, 1,     true, false, false],
            [1, 1,     false, true, false],
            ['a', 'b', false, false, true],
            [
                new \DateTime('-5 days'),
                new \DateTime('+5 days'),
                false, false, true,
            ],
        ];
    }
}
