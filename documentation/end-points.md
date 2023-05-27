# End Points

For all end points we are using basic authentication with the following credentials:

```admin:admin``` 

## Sails

* GET `/api/sails?_format=json`

Get all available sails.

```json
[
    {
        "label": "New Sail",
        "id": "1",
        "departure_time": "2023-05-17T22:25:18",
        "arrival_time": "",
        "wait_time": "",
        "size": "1",
        "dock": "1"
    },
    {
        "label": "Second Sail",
        "id": "2",
        "departure_time": "2023-06-03T13:00:59",
        "arrival_time": "",
        "wait_time": "",
        "size": "1",
        "dock": "2"
    }
]
```

* GET `/sail/{id}?_format=json`

Get a sail by id

```json
{
    "id": [
        {
            "value": 1
        }
    ],
    "uuid": [
        {
            "value": "b6cb8b9f-ec06-42b2-8794-2c872f10556f"
        }
    ],
    "revision_id": [
        {
            "value": 7
        }
    ],
    "langcode": [
        {
            "value": "en"
        }
    ],
    "revision_timestamp": [
        {
            "value": "2023-05-09T01:50:18+00:00",
            "format": "Y-m-d\\TH:i:sP"
        }
    ],
    "revision_uid": [
        {
            "target_id": 1,
            "target_type": "user",
            "target_uuid": "c92aef0c-a2f2-47e0-acb4-53df0ea2db7c",
            "url": "/user/1"
        }
    ],
    "revision_log": [],
    "label": [
        {
            "value": "New Sail"
        }
    ],
    "operator": [
        {
            "target_id": 1,
            "target_type": "operator",
            "target_uuid": "fdf2e88f-9704-45e2-8194-9c03759bb843",
            "url": "/operator/1"
        }
    ],
    "departure_time": [
        {
            "value": "2023-01-25T12:59:58-05:00"
        }
    ],
    "wait_time": [
        {
            "value": 30
        }
    ],
    "arrival_time": [],
    "boat": [
        {
            "target_id": 1,
            "target_type": "boat",
            "target_uuid": "ca628473-59c0-48cf-a3fb-f5446125cffc",
            "url": "/boat/1"
        }
    ],
    "dock": [
        {
            "target_id": 1,
            "target_type": "dock",
            "target_uuid": "cedac402-0ebf-4426-a305-64d2c1af6490",
            "url": "/dock/1"
        }
    ],
    "route": [
        {
            "target_id": 1,
            "target_type": "island",
            "target_uuid": "a8f601a0-fef9-4881-807f-f332dc29a744",
            "url": "/island/1"
        }
    ],
    "status": [
        {
            "value": true
        }
    ],
    "description": [
        {
            "value": "<p>Lorem Ipsum</p>",
            "format": "basic_html",
            "processed": "<p>Lorem Ipsum</p>"
        }
    ],
    "uid": [
        {
            "target_id": 1,
            "target_type": "user",
            "target_uuid": "c92aef0c-a2f2-47e0-acb4-53df0ea2db7c",
            "url": "/user/1"
        }
    ],
    "created": [
        {
            "value": "2023-05-09T01:50:14+00:00",
            "format": "Y-m-d\\TH:i:sP"
        }
    ],
    "changed": [
        {
            "value": "2023-05-10T00:14:56+00:00",
            "format": "Y-m-d\\TH:i:sP"
        }
    ],
    "default_langcode": [
        {
            "value": true
        }
    ],
    "revision_translation_affected": [
        {
            "value": true
        }
    ],
    "moderation_state": [
        {
            "value": "published"
        }
    ]
}
```

* POST `/api/sail?_format=json`

Create a sail.

```json
{
        "label": {
            "value": "XXX Sail"
        },
        "operator": {
            "value": "1"
        },
        "boat": {
            "value": "1"
        },
        "dock": {
            "value": "1"
        },
        "route": {
            "value": "1"
        },
        "departure_time": {
            "value": "2023-05-17T22:25:18+00:00"
        },
        "wait_time": {
            "value": "10"
        }
    }
```
