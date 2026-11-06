<style>
    /* Keep page introductions compact across every admin section on phones. */
    @media screen and (max-width: 767px) {
        .overview .ov-content {
            padding-top: 16px;
        }

        .overview .ov-content .ov-heading {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 14px;
        }

        .overview .ov-content .ov-heading > div:first-child {
            min-width: 0;
            width: 100%;
        }

        .overview .ov-content .ov-heading .ov-eyebrow {
            font-size: 8px;
            letter-spacing: 1.1px;
            line-height: 1.5;
            margin: 0 0 4px;
        }

        .overview .ov-content .ov-heading h1 {
            font-size: clamp(18px, 4.8vw, 21px);
            font-weight: 600;
            letter-spacing: -.5px;
            line-height: 1.3;
            margin: 0 0 5px;
            overflow-wrap: anywhere;
        }

        .overview .ov-content .ov-heading .ov-subtitle {
            font-size: 10px;
            line-height: 1.5;
            margin: 0;
        }

        .overview .ov-content .ov-heading .ov-actions {
            width: 100%;
            gap: 6px;
            flex-wrap: wrap;
        }

        .overview .ov-content .ov-heading .ov-button {
            font-size: 10px;
            line-height: 1.4;
            padding: 8px 10px;
            border-radius: 8px;
            min-height: 34px;
        }

        .overview .ov-content .ov-heading .ov-button .material-symbols-outlined {
            font-size: 15px;
        }

        .program .admin-rental-heading {
            align-items: flex-start;
            gap: 10px;
            margin-top: 12px;
            margin-bottom: 14px;
        }

        .program .admin-rental-heading h1 {
            font-size: clamp(18px, 4.8vw, 21px);
            letter-spacing: -.5px;
            line-height: 1.3;
            margin: 4px 0 5px;
            overflow-wrap: anywhere;
        }

        .program .admin-rental-heading p {
            font-size: 10px;
            line-height: 1.5;
        }

        .program .admin-rental-heading .muted {
            font-size: 8px;
            letter-spacing: 1.1px;
        }

        .program .admin-rental-heading .program-button {
            font-size: 10px;
            padding: 8px 10px;
        }
    }
</style>
