<?php

namespace Modules\Shared\Domain\Entities;

class S3ImageFile
{
    private $uuid;
    private $key;
    private $bucket;
    private $name;
    private $originalName;
    private $ext;

    public function __construct($uuid, $key, $bucket, $name, $originalName, $ext)
    {
        $this->uuid = $uuid;
        $this->key = $key;
        $this->bucket = $bucket;
        $this->name = $name;
        $this->originalName = $originalName;
        $this->ext = $ext;
    }

    // Getters

    public function getUuid()
    {
        return $this->uuid;
    }

    public function getKey()
    {
        return $this->key;
    }

    public function getBucket()
    {
        return $this->bucket;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getOriginalName()
    {
        return $this->originalName;
    }

    public function getExt()
    {
        return $this->ext;
    }

    // Setters

    public function setUuid($uuid)
    {
        $this->uuid = $uuid;
    }

    public function setKey($key)
    {
        $this->key = $key;
    }

    public function setBucket($bucket)
    {
        $this->bucket = $bucket;
    }

    public function setName($name)
    {
        $this->name = $name;
    }

    public function setOriginalName($originalName)
    {
        $this->originalName = $originalName;
    }

    public function setExt($ext)
    {
        $this->ext = $ext;
    }
}
