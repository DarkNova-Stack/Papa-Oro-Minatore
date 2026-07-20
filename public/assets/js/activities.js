 /* ==============================================
           ACTIVITIES-CS 217 THEMED DIV SHAPES
        ============================================== */

        (function () {

            var section = document.querySelector(".activities-coming-soon-page");
            if (!section) return;

            var types = [
                "activities-cs-gold-dot",
                "activities-cs-gold-dot",
                "activities-cs-gold-dot",
                "activities-cs-gold-dot",
                "activities-cs-crystal",
                "activities-cs-crystal",
                "activities-cs-crystal",
                "activities-cs-mini-book",
                "activities-cs-mini-book",
                "activities-cs-hex",
                "activities-cs-hex",
                "activities-cs-mountain",
                "activities-cs-lantern",
                "activities-cs-chest",
                "activities-cs-key",
                "activities-cs-scroll",
                "activities-cs-wheel",
                "activities-cs-cave",
                "activities-cs-rail",
                "activities-cs-compass",
                "activities-cs-fossil",
                "activities-cs-pickaxe"
            ];

            var animations = [
                "activities-cs-float",
                "activities-cs-spin",
                "activities-cs-pulse",
                "activities-cs-drift",
                "activities-cs-twinkle",
                "activities-cs-orbit",
                "activities-cs-wobble"
            ];

            var container = document.createElement("div");
            container.className = "activities-cs-icons";
            section.appendChild(container);

            for (var i = 0; i < 217; i++) {

                var el = document.createElement("div");
                var type = types[Math.floor(Math.random() * types.length)];
                var anim = animations[Math.floor(Math.random() * animations.length)];
                el.className = "activities-cs-icon " + type + " " + anim;

                el.style.left = Math.random() * 100 + "%";
                el.style.top = Math.random() * 100 + "%";

                var tier = Math.random();
                if (tier > 0.92) {
                    el.style.transform = "scale(" + (1.6 + Math.random() * 0.8) + ")";
                    el.style.opacity = 0.35 + Math.random() * 0.25;
                } else if (tier > 0.55) {
                    el.style.transform = "scale(" + (1 + Math.random() * 0.4) + ")";
                    el.style.opacity = 0.18 + Math.random() * 0.2;
                } else {
                    el.style.transform = "scale(" + (0.5 + Math.random() * 0.4) + ")";
                    el.style.opacity = 0.08 + Math.random() * 0.12;
                }

                el.style.animationDelay = (Math.random() * 12) + "s";
                el.style.animationDuration = (4 + Math.random() * 10) + "s";

                container.appendChild(el);
            }

        })();