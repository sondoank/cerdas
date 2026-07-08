<template>
    <div>
        <div ref="editor"></div>
    </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount, watch } from "vue";

// Props
const props = defineProps({
    modelValue: {
        type: String,
        default: "",
    },
    height: {
        type: String,
        default: "300px", // Tinggi default
    },
});

// Emit event
const emit = defineEmits(["update:modelValue"]);

// References
const editor = ref(null);
let editorInstance = null;

// CKEditor Initialization
onMounted(() => {
    ClassicEditor.create(editor.value, {
        toolbar: [
            "heading",
            "|",
            "bold",
            "italic",
            "link",
            "bulletedList",
            "numberedList",
            "|",
            "blockQuote",
            "undo",
            "redo",
        ],
    })
        .then((instance) => {
            editorInstance = instance;

            // Atur tinggi editor
            editorInstance.ui.view.editable.element.style.height = props.height;

            // Set initial value
            instance.setData(props.modelValue);

            // Listen for changes
            instance.model.document.on("change:data", () => {
                const data = instance.getData();
                emit("update:modelValue", data);
            });
        })
        .catch((error) => {
            console.error("CKEditor initialization error:", error);
        });
});

// Destroy CKEditor instance on unmount
onBeforeUnmount(() => {
    if (editorInstance) {
        editorInstance.destroy();
        editorInstance = null;
    }
});

// Watch for external changes to modelValue
watch(
    () => props.modelValue,
    (newValue) => {
        if (editorInstance && editorInstance.getData() !== newValue) {
            editorInstance.setData(newValue);
        }
    }
);
</script>