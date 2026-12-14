/**
 * Contact form: checks the fields in the browser so an empty or wrong submit shows the
 * problems straight away instead of reloading the page. The server still validates
 * everything (and its messages arrive in `serverErrors` after a reload).
 *
 * Errors appear when the visitor leaves a field they have typed in, or when they press
 * Submit. A shown error clears as soon as the field is fixed.
 *
 * An error that appears when a field is left or changed is read out once through the
 * form's polite live region (x-ref="announcer"), half a second later so it doesn't talk
 * over the next field. After a failed submit (or a server error) focus moves to the first
 * bad field, which reads its error, so those aren't announced again.
 *
 * @param {{ messages: Record<string, Record<string, string>>, serverErrors: Record<string, string[]> }} config
 */
export default function contactForm({ messages, serverErrors }) {
    return {
        submitting: false,
        errors: {},
        touched: {},
        /** Fields whose current error has been read out (or reached by focus). */
        announced: {},
        announcedField: null,
        announceTimer: null,

        init() {
            for (const [name, list] of Object.entries(serverErrors || {})) {
                this.errors[name] = list[0];
                this.announced[name] = true;
            }

            const firstServerError = this.firstInvalidField();
            if (firstServerError) {
                this.$nextTick(() => firstServerError.focus());
            }
        },

        /** The message for a field's current problem, or '' when it is fine. */
        messageFor(field) {
            const text = messages[field.name] || {};
            const validity = field.validity;

            if (validity.valueMissing) {
                return text.required || '';
            }
            if (validity.typeMismatch || validity.patternMismatch) {
                return text.invalid || '';
            }

            return '';
        },

        check(field) {
            if (!field?.name || !field.willValidate) {
                return;
            }

            const message = this.messageFor(field);
            if (message) {
                this.errors[field.name] = message;
            } else {
                this.clearError(field.name);
            }
        },

        clearError(name) {
            delete this.errors[name];
            delete this.announced[name];

            // A fixed field's old message shouldn't be found later when reading the page
            if (this.announcedField === name) {
                clearTimeout(this.announceTimer);
                this.$refs.announcer.textContent = '';
                this.announcedField = null;
            }
        },

        /** Read a newly shown error out once, after the screen reader has announced the next field. */
        announce(name) {
            if (!this.errors[name] || this.announced[name]) {
                return;
            }

            this.announced[name] = true;
            this.announcedField = name;
            clearTimeout(this.announceTimer);
            this.$refs.announcer.textContent = '';
            this.announceTimer = setTimeout(() => {
                this.$refs.announcer.textContent = this.errors[name] || '';
            }, 500);
        },

        /** Leaving a field shows its error, but only once the visitor has typed or picked something. */
        onBlur(event) {
            if (this.touched[event.target.name]) {
                this.check(event.target);
                this.announce(event.target.name);
            }
        },

        onInput(event) {
            this.touched[event.target.name] = true;
            if (this.errors[event.target.name]) {
                this.check(event.target);
            }
        },

        /** Selects and the checkbox commit on change, so check them right away. */
        onChange(event) {
            this.touched[event.target.name] = true;
            if (event.target.matches('select, [type=checkbox]') || this.errors[event.target.name]) {
                this.check(event.target);
                this.announce(event.target.name);
            }
        },

        hasError(name) {
            return Boolean(this.errors[name]);
        },

        firstInvalidField() {
            return [...this.$root.elements].find((field) => field.name && this.errors[field.name]);
        },

        submit(event) {
            for (const field of this.$root.elements) {
                this.check(field);
            }

            const firstInvalid = this.firstInvalidField();
            if (firstInvalid) {
                event.preventDefault();

                // Focus reads the first error; don't announce these again on blur
                for (const name of Object.keys(this.errors)) {
                    this.announced[name] = true;
                }
                clearTimeout(this.announceTimer);
                this.$refs.announcer.textContent = '';
                firstInvalid.focus();

                return;
            }

            this.submitting = true;
        },
    };
}
