<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Tool;
use App\Models\ToolFaq;
use App\Models\ToolSeoSection;
use Illuminate\Database\Seeder;
use RuntimeException;

class RequirementsTxtToPyprojectTomlConverterSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'developer-tools')->first();

        if (! $category) {
            throw new RuntimeException('Developer tools category was not found.');
        }

        $tool = Tool::updateOrCreate(
            ['slug' => 'requirements-txt-to-pyproject-toml-converter'],
            [
                'category_id' => $category->id,
                'name' => 'Requirements.txt to pyproject.toml Converter',
                'short_description' => 'Convert Python requirements.txt dependencies into a pyproject.toml project configuration with build-system settings, project metadata, and dependency warnings.',
                'description' => '<p>The Requirements.txt to pyproject.toml Converter helps Python developers migrate dependency lists into a modern project configuration. Paste a requirements.txt file or select a local text file to generate a pyproject.toml document.</p><p>Configure project metadata, Python version requirements, and a build backend such as Setuptools, Hatchling, or Flit. The converter recognizes common package requirements, version constraints, extras, and environment markers, and reports entries that need manual review.</p><p>Conversion runs in your browser. The generated TOML is syntax-checked, but you should review warnings and validate the resulting project with your Python packaging tools before publishing or installing it.</p>',
                'icon' => null,
                'meta_title' => 'requirements.txt to pyproject.toml Converter | Free Online',
                'meta_description' => 'Convert requirements.txt to pyproject.toml online. Configure PEP 621 metadata, dependencies, and build backends (uv, Poetry, Hatch) 100% in your browser.',
                'og_image' => null,
                'sort_order' => 35,
                'is_featured' => false,
                'is_popular' => false,
                'status' => true,
            ]
        );

        $sections = [
            'what_is_requirements_txt_to_pyproject_toml' => [
                'heading' => 'What Is a requirements.txt to pyproject.toml Converter?',
                'content' => '<p>A requirements.txt to pyproject.toml converter helps migrate a Python dependency list into a project configuration file. A requirements.txt file commonly lists packages and version constraints used by pip, while pyproject.toml can define project metadata, runtime dependencies, Python compatibility, and build-system requirements.</p><p>The files serve related but different purposes. A requirements file may also contain pip-specific directives, included files, editable installs, or hash options that do not map directly to the standard PEP 621 project dependency field. These entries need appropriate review during migration.</p>',
                'sort_order' => 10,
                'status' => true,
            ],

            'how_to_convert_requirements_txt' => [
                'heading' => 'How to Convert requirements.txt to pyproject.toml',
                'content' => '<p>Use the converter to prepare a starting pyproject.toml file from your existing Python dependencies.</p><ol><li>Paste your requirements.txt content or select a local .txt file.</li><li>Enter your project name and version.</li><li>Set the Python version requirement and choose a supported build backend.</li><li>Add optional project description and author information.</li><li>Review the generated TOML and inspect any line-specific warnings.</li><li>Copy the result or download it as pyproject.toml.</li></ol><p>Before committing the file, compare the generated dependencies with your original requirements and validate the project using the packaging tools used by your project.</p>',
                'sort_order' => 20,
                'status' => true,
            ],

            'requirements_txt_vs_pyproject_toml' => [
                'heading' => 'requirements.txt vs pyproject.toml',
                'content' => '<p>A requirements.txt file is commonly used to specify packages for installation with pip. It can contain package requirements, version constraints, environment markers, and pip-specific options. It is often used for environment setup or deployment workflows.</p><p>A pyproject.toml file provides a standardized location for Python project metadata and build configuration. With the PEP 621 project table, a project can define its name, version, Python compatibility, and dependencies in a structured format.</p><p>Moving dependencies to pyproject.toml does not automatically replace every requirements-file workflow. Deployment lock files, development requirements, constraints, indexes, hashes, and environment-specific installation steps may still need their own configuration.</p>',
                'sort_order' => 30,
                'status' => true,
            ],

            'dependency_versions_and_environment_markers' => [
                'heading' => 'Preserving Python Dependency Versions and Markers',
                'content' => "<p>Dependency constraints communicate which package versions a project can use. Common operators include == for an exact version, >= for a minimum version, <= for a maximum version, ~= for compatible releases, and != for excluded versions. Multiple constraints can be combined.</p><p>Environment markers can make a dependency conditional on factors such as the Python version or operating system. Extras can request optional features provided by a package. The converter preserves recognized requirement lines in the generated dependency list, but complex or malformed entries should be checked manually.</p><p>Preserving a requirement string is not the same as confirming that every package exists or that all constraints can be resolved together. Use your project's package-management workflow to verify dependency compatibility.</p>",
                'sort_order' => 40,
                'status' => true,
            ],

            'python_build_backends' => [
                'heading' => 'Choosing a Python Build Backend',
                'content' => '<p>The build-system table in pyproject.toml specifies the packages needed to build a project and the backend responsible for the build process. This converter provides three common choices.</p><ul><li><strong>Setuptools:</strong> a widely used backend that supports many established Python packaging workflows.</li><li><strong>Hatchling:</strong> a modern backend often used in projects configured around Hatch.</li><li><strong>Flit:</strong> a backend designed for streamlined packaging workflows, particularly for Python packages with straightforward layouts.</li></ul><p>Choose the backend that fits your repository, package layout, and build requirements. Selecting a backend in the converter does not configure package discovery, data files, scripts, or other project-specific packaging details automatically.</p>',
                'sort_order' => 50,
                'status' => true,
            ],

            'validate_generated_pyproject_toml' => [
                'heading' => 'How to Validate a Generated pyproject.toml File',
                'content' => '<p>A successful TOML parse confirms that the generated document follows TOML syntax. It does not prove that the project metadata follows every packaging specification or that the dependency set can be installed successfully.</p><p>After conversion, review all warnings, verify the project name and version, confirm the Python version requirement, and inspect dependency markers and direct references. Then use the packaging and dependency tools appropriate to your project to validate the configuration and test a build.</p><p>Do not assume that pip options, hashes, included requirements files, editable installs, or private package index settings have been migrated just because a pyproject.toml file was generated.</p>',
                'sort_order' => 60,
                'status' => true,
            ],

            'browser_local_conversion_and_file_handling' => [
                'heading' => 'Browser-Based Conversion and File Handling',
                'content' => '<p>The converter processes pasted requirements and selected text files in your browser. It does not need to upload the source file to a conversion server. The workspace supports pasting text, selecting a local file, reviewing the generated configuration, copying the TOML, and downloading the result.</p><p>Local processing describes how this tool handles the conversion; it does not guarantee the privacy or security of other browser extensions, devices, or applications. Review the generated configuration before using it in a production project.</p>',
                'sort_order' => 70,
                'status' => true,
            ],
        ];

        foreach ($sections as $sectionKey => $section) {
            ToolSeoSection::updateOrCreate(
                [
                    'tool_id' => $tool->id,
                    'section_key' => $sectionKey,
                ],
                [
                    'heading' => $section['heading'],
                    'content' => $section['content'],
                    'sort_order' => $section['sort_order'],
                    'status' => $section['status'],
                ]
            );
        }

        $faqs = [
            [
                'question' => 'How do I convert requirements.txt to pyproject.toml?',
                'answer' => 'Paste or upload your requirements.txt file, configure the project metadata and build backend, review the generated TOML and warnings, then copy or download pyproject.toml.',
                'sort_order' => 10,
            ],
            [
                'question' => 'Does the converter preserve package version constraints?',
                'answer' => 'It preserves recognized requirement strings containing common version operators, extras, direct references, and environment markers. Review warnings and validate complex requirements with your Python packaging tools.',
                'sort_order' => 20,
            ],
            [
                'question' => 'Can I convert requirements.txt with environment markers?',
                'answer' => 'The converter supports common requirement lines with environment markers. Because it uses browser-side syntax checks rather than the full Python packaging parser, review complex marker expressions before using the generated file.',
                'sort_order' => 30,
            ],
            [
                'question' => 'What build backends can I select?',
                'answer' => 'You can choose Setuptools, Hatchling, or Flit. The generated build-system table includes the corresponding build requirement and backend identifier.',
                'sort_order' => 40,
            ],
            [
                'question' => 'Does the converter handle editable installs and included requirements files?',
                'answer' => 'Editable installs and included or constraint files need manual review. The converter warns about these entries rather than treating them as ordinary project dependencies.',
                'sort_order' => 50,
            ],
            [
                'question' => 'Does a valid TOML file guarantee that my Python project will build?',
                'answer' => 'No. TOML syntax validation does not confirm package availability, dependency resolution, complete packaging metadata, or build success. Validate the configuration with your Python packaging workflow.',
                'sort_order' => 60,
            ],
            [
                'question' => 'Are my requirements uploaded to a server?',
                'answer' => 'The conversion runs in your browser and does not require uploading the requirements file to a conversion server. Your wider browser environment and other extensions remain outside the converter’s control.',
                'sort_order' => 70,
            ],
            [
                'question' => 'Can I download the converted pyproject.toml file?',
                'answer' => 'Yes. After the converter generates the output, use the download button to save it as pyproject.toml. Review warnings and verify the file before using it in your project.',
                'sort_order' => 80,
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
                    'status' => true,
                ]
            );
        }
    }
}