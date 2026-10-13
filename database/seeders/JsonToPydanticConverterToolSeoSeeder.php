<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Tool;
use App\Models\ToolFaq;
use App\Models\ToolSeoSection;
use Illuminate\Database\Seeder;
use RuntimeException;

class JsonToPydanticConverterToolSeoSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'developer-tools')->first();

        if (! $category) {
            throw new RuntimeException('Developer Tools category was not found.');
        }

        $tool = Tool::updateOrCreate(
            ['slug' => 'json-to-pydantic-converter'],
            [
                'category_id' => $category->id,
                'name' => 'JSON to Pydantic Converter',
                'short_description' => 'Convert JSON data into Python Pydantic models with nested types, optional fields, and Pydantic v1 or v2 syntax.',
                'description' => 'Generate Python Pydantic models from JSON examples online. Inspect inferred field types, nested models, nullable values, and generated Python code before copying or downloading the result.',
                'icon' => null,
                'meta_title' => 'JSON to Pydantic Converter Online | AabiTech',
                'meta_description' => 'Convert JSON to Pydantic models online. Generate Python classes with nested types, optional fields, and Pydantic v1 or v2 syntax.',
                'og_image' => null,
                'sort_order' => 0,
                'is_featured' => false,
                'is_popular' => false,
                'status' => true,
            ]
        );

        $sections = [
            [
                'section_key' => 'introduction',
                'heading' => 'Convert JSON to Pydantic Models Online',
                'content' => "<p>A JSON to Pydantic converter helps Python developers turn JSON examples into structured Python models. Instead of manually writing every field and type annotation, you can provide a JSON object and generate a starting point for your data models.</p><p>Pydantic models define the structure of application data and support validation through Python type annotations. They are useful for API request bodies, API responses, configuration files, and data exchanged between services.</p><p>Use this converter to generate model code from representative JSON data, review the inferred types, and adapt the result to your application.</p>",
                'sort_order' => 1,
            ],
            [
                'section_key' => 'how-it-works',
                'heading' => 'How to Use the JSON to Pydantic Converter',
                'content' => "<ol><li>Paste a valid JSON object into the input editor.</li><li>Choose the Pydantic version supported by your project, if the converter provides a version option.</li><li>Generate the Python model code.</li><li>Review field types, nested models, optional values, and generated class names.</li><li>Copy the code or download it if those options are available.</li><li>Test the generated models with your actual data and make any required adjustments.</li></ol><p>The generated code is a starting point. Review it before using it in production, especially when the JSON example does not represent every possible value.</p>",
                'sort_order' => 2,
            ],
            [
                'section_key' => 'what-is-pydantic',
                'heading' => 'What Is Pydantic?',
                'content' => "<p><a href=\"https://docs.pydantic.dev/\">Pydantic</a> is a Python library for defining data models using type annotations and validating data against those models. It is widely used in applications that process structured input, application settings, and API data.</p><p>A Pydantic model typically extends <code>BaseModel</code>. Its attributes define the expected fields and their Python types. Pydantic then validates supplied data according to the model and the configured validation behavior.</p><p>For example, a JSON object containing a name and age can be represented by a Python class with a string field and an integer field. Larger JSON structures may require nested models, lists, dictionaries, and union types.</p>",
                'sort_order' => 3,
            ],
            [
                'section_key' => 'pydantic-v1-v2',
                'heading' => 'Pydantic v1 vs Pydantic v2',
                'content' => "<p>Pydantic v1 and v2 share the core idea of defining data models with Python type annotations, but some APIs and configuration patterns differ. Select the version that matches the dependencies in your project.</p><p>Pydantic v2 uses APIs such as <code>model_validate()</code> and <code>model_dump()</code>. Pydantic v1 commonly uses <code>parse_obj()</code> and <code>dict()</code>. Configuration and custom validation syntax can also differ between versions.</p><p>A generated model may need adjustments when moved between versions. Always verify imports, configuration, custom validators, and serialization behavior against the official documentation for your installed version.</p>",
                'sort_order' => 4,
            ],
            [
                'section_key' => 'type-inference',
                'heading' => 'How JSON Types Become Python Types',
                'content' => "<p>A JSON-to-Pydantic conversion starts by interpreting the values in the input data and mapping them to suitable Python annotations. A string generally maps to <code>str</code>, a whole number to <code>int</code>, a decimal number to <code>float</code>, a Boolean to <code>bool</code>, and an array to a list type.</p><p>A JSON object may become a separate nested Pydantic model or a dictionary type, depending on the converter implementation and selected options. Arrays containing objects can be represented as lists of nested models.</p><p>JSON does not declare a complete schema for every possible value. Inferred types therefore reflect the supplied example, not necessarily every value your application will receive.</p>",
                'sort_order' => 5,
            ],
            [
                'section_key' => 'nested-models',
                'heading' => 'Generate Nested Pydantic Models',
                'content' => "<p>JSON commonly contains objects inside other objects. For example, a customer record may contain an address object, while an order may contain a customer and a list of items.</p><p>These structures can be represented using nested Pydantic classes. A parent model references the child model through a field annotation, helping keep the data structure explicit and reusable.</p><p>Review the generated class names and model definitions when working with deeply nested JSON. Make sure each referenced class is defined or imported correctly and that list item types match the actual input structure.</p>",
                'sort_order' => 6,
            ],
            [
                'section_key' => 'optional-nullable',
                'heading' => 'Optional and Nullable JSON Fields',
                'content' => "<p>Missing fields and fields containing JSON <code>null</code> are not the same thing. A missing field is absent from an object, while a nullable field is present with a null value.</p><p>In Python type annotations, <code>str | None</code> expresses that a value can be a string or <code>None</code>. Whether a field may be omitted also depends on its default and the model definition.</p><p>A single JSON example may not reveal whether a field is optional in every valid record. If a field is sometimes absent, inspect additional representative examples and adjust the generated model accordingly.</p>",
                'sort_order' => 7,
            ],
            [
                'section_key' => 'field-names',
                'heading' => 'JSON Field Names and Python Naming',
                'content' => "<p>JSON property names may use camelCase, spaces, hyphens, or names that are not valid Python identifiers. A generated model may need Python-friendly attribute names and aliases to preserve the original JSON keys.</p><p>For example, a JSON key such as <code>firstName</code> can be represented by a Python attribute such as <code>first_name</code>, with an alias used when reading or serializing data.</p><p>Check alias configuration and serialization settings before connecting generated models to an external API. The expected field names may differ between Python attributes and the JSON payload.</p>",
                'sort_order' => 8,
            ],
            [
                'section_key' => 'json-validation',
                'heading' => 'Validate JSON Before Generating Models',
                'content' => "<p>Valid JSON is essential for reliable model generation. JSON objects require double-quoted property names, strings must use double quotes, and trailing commas are not allowed.</p><p>If the input cannot be parsed, check for missing commas, unmatched braces, invalid quotation marks, and comments that are not part of the JSON standard. Make sure the complete object or array has been included.</p><p>You can also use the <a href=\"/tools/json-formatter-validator\">JSON Formatter and Validator</a> to inspect and validate JSON before converting it into Python models.</p>",
                'sort_order' => 9,
            ],
            [
                'section_key' => 'example',
                'heading' => 'Example: JSON Input and Pydantic Output',
                'content' => "<p>Consider this JSON object representing a user:</p><pre><code>{\n  \"name\": \"Ayesha\",\n  \"age\": 25,\n  \"active\": true\n}</code></pre><p>A corresponding Pydantic model could look like this:</p><pre><code>from pydantic import BaseModel\n\nclass User(BaseModel):\n    name: str\n    age: int\n    active: bool</code></pre><p>This simple example illustrates the relationship between JSON values and Python type annotations. Larger examples may produce multiple classes for nested objects or list items. The exact generated code depends on the converter options and implementation.</p>",
                'sort_order' => 10,
            ],
            [
                'section_key' => 'fastapi',
                'heading' => 'Use Generated Models with FastAPI',
                'content' => "<p>Pydantic models are commonly used with <a href=\"https://fastapi.tiangolo.com/\">FastAPI</a> to describe and validate API request bodies and response data. A generated model can provide a useful starting point when building endpoints around an existing JSON payload.</p><p>After generating the model, import it into your FastAPI application and use it in an endpoint signature where appropriate. Then test valid requests, missing fields, unexpected values, and invalid types.</p><p>Generating a model does not automatically create a complete API endpoint or guarantee that the inferred schema matches your API contract. Review validation rules and response requirements separately.</p>",
                'sort_order' => 11,
            ],
            [
                'section_key' => 'best-practices',
                'heading' => 'Best Practices for Generated Pydantic Models',
                'content' => "<ul><li>Use representative JSON samples rather than relying on a single unusual record.</li><li>Confirm whether fields are required, optional, or nullable.</li><li>Review nested classes and collection element types.</li><li>Check field aliases when JSON names differ from Python naming conventions.</li><li>Choose the Pydantic version that matches your project.</li><li>Add domain-specific constraints and custom validators where necessary.</li><li>Test both valid and invalid input against the generated models.</li><li>Review serialization behavior before returning model data from an API.</li></ul><p>Generated code should be reviewed and tested before it becomes part of a production application.</p>",
                'sort_order' => 12,
            ],
            [
                'section_key' => 'privacy',
                'heading' => 'JSON Input and Data Privacy',
                'content' => "<p>JSON payloads may contain personal information, API responses, internal configuration, or other sensitive data. Use sample data that is appropriate for the processing environment and avoid sharing secrets unnecessarily.</p><p>Before using any online converter with confidential information, review how the tool processes input and whether data is transmitted or retained. Do not assume that a website processes all input locally unless its implementation and behavior confirm that claim.</p><p>For production systems, keep credentials and sensitive values out of sample payloads whenever possible.</p>",
                'sort_order' => 13,
            ],
        ];

        foreach ($sections as $section) {
            ToolSeoSection::updateOrCreate(
                [
                    'tool_id' => $tool->id,
                    'section_key' => $section['section_key'],
                ],
                [
                    'heading' => $section['heading'],
                    'content' => $section['content'],
                    'sort_order' => $section['sort_order'],
                    'status' => true,
                ]
            );
        }

        $faqs = [
            [
                'question' => 'What is a JSON to Pydantic converter?',
                'answer' => 'A JSON to Pydantic converter generates Python Pydantic model definitions from JSON example data. The generated classes describe fields and inferred types and can be used as a starting point for data validation.',
                'sort_order' => 1,
            ],
            [
                'question' => 'How do I convert JSON to a Pydantic model?',
                'answer' => 'Paste a valid JSON example into the converter, generate the model code, and review the resulting Python classes. Check field types, nested objects, optional values, and aliases before using the code in your project.',
                'sort_order' => 2,
            ],
            [
                'question' => 'Does the converter support Pydantic v2?',
                'answer' => 'Use the Pydantic v2 option if it is available in the tool. Review the generated imports and APIs against the version installed in your project, because Pydantic v1 and v2 differ in some areas.',
                'sort_order' => 3,
            ],
            [
                'question' => 'Can I generate Pydantic v1 models?',
                'answer' => 'If the converter offers a Pydantic v1 mode, select it before generating the code. Confirm that the resulting model syntax and configuration match your project dependencies.',
                'sort_order' => 4,
            ],
            [
                'question' => 'Can JSON objects inside other objects become nested models?',
                'answer' => 'Yes, nested JSON objects can be represented as separate Pydantic models. Review the generated class names and references to ensure the structure matches the data you expect to validate.',
                'sort_order' => 5,
            ],
            [
                'question' => 'How are JSON arrays converted to Python types?',
                'answer' => 'JSON arrays are generally represented using Python list annotations. When an array contains objects, those elements may be represented using a nested Pydantic model. The inferred item type depends on the input and converter behavior.',
                'sort_order' => 6,
            ],
            [
                'question' => 'How does Pydantic handle JSON null values?',
                'answer' => 'A JSON null value corresponds to Python None. A field that accepts null may use a union such as str | None, but whether the field can be omitted also depends on its default and model definition.',
                'sort_order' => 7,
            ],
            [
                'question' => 'What is the difference between an optional and nullable field?',
                'answer' => 'A nullable field can accept a null value. An optional field in the sense of being omittable can be absent from the input. These are different behaviors and should be modeled explicitly.',
                'sort_order' => 8,
            ],
            [
                'question' => 'Can the converter handle camelCase JSON keys?',
                'answer' => 'CamelCase keys can require Python-friendly attribute names and aliases. Review the generated model configuration to ensure the original JSON keys are accepted and serialized as intended.',
                'sort_order' => 9,
            ],
            [
                'question' => 'Does JSON to Pydantic conversion validate my application data?',
                'answer' => 'The converter generates model definitions from an example; it does not by itself prove that every possible application payload is valid. Use the generated models to validate actual input and add any domain-specific constraints that are required.',
                'sort_order' => 10,
            ],
            [
                'question' => 'Why must my input be valid JSON?',
                'answer' => 'The converter needs to parse the JSON structure to infer fields and values. Invalid quotation marks, missing commas, unmatched braces, and trailing commas can prevent parsing.',
                'sort_order' => 11,
            ],
            [
                'question' => 'Can I use generated Pydantic models with FastAPI?',
                'answer' => 'Yes. Pydantic models are commonly used to define request and response data in FastAPI applications. Review the model fields and validation requirements before using a generated class in an endpoint.',
                'sort_order' => 12,
            ],
            [
                'question' => 'Can a JSON example reveal every field type?',
                'answer' => 'No. A single example only shows the values present in that sample. It may not reveal other possible types, missing fields, nullable values, or all variants in a collection. Use representative samples and review the inferred schema.',
                'sort_order' => 13,
            ],
            [
                'question' => 'What should I do if a field has different types in different records?',
                'answer' => 'Review the full range of possible values and use an appropriate union or custom validation rule when necessary. A single JSON example may not reveal the type variations found in other records.',
                'sort_order' => 14,
            ],
            [
                'question' => 'Can I use generated models directly in production?',
                'answer' => 'Treat generated code as a starting point. Review required fields, aliases, nested models, validation constraints, serialization behavior, and compatibility with your installed Pydantic version. Test the model with representative valid and invalid data.',
                'sort_order' => 15,
            ],
            [
                'question' => 'Is JSON to Pydantic conversion the same as JSON Schema conversion?',
                'answer' => 'No. JSON to Pydantic conversion generates Python model definitions. JSON Schema describes data structure and validation rules in a JSON-based schema format. The two formats can be related, but they are not interchangeable.',
                'sort_order' => 16,
            ],
            [
                'question' => 'Can I convert a JSON array at the root level?',
                'answer' => 'A root-level JSON array needs a representation appropriate to the intended application, such as a typed list or a model that contains a list field. Check whether the converter supports root arrays and review the generated output.',
                'sort_order' => 17,
            ],
            [
                'question' => 'Should I include sensitive information in JSON examples?',
                'answer' => 'Avoid including passwords, API keys, access tokens, or confidential personal data in sample payloads. Before processing sensitive information with an online tool, verify its data-handling behavior and privacy policy.',
                'sort_order' => 18,
            ],
        ];

        foreach ($faqs as $faq) {
            ToolFaq::updateOrCreate(
                [
                    'tool_id' => $tool->id,
                    'question' => $faq['question'],
                ],
                [
                    'answer' => $faq['answer'],
                    'sort_order' => $faq['sort_order'],
                ]
            );
        }
    }
}