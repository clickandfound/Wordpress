import React from 'react';
import { useParams, Link } from 'react-router-dom';
import { ArrowLeft, CheckCircle2 } from 'lucide-react';
import { Card, CardContent } from '../components/ui/card';
import Header from '../components/Header';
import Footer from '../components/Footer';
import { servicesData } from '../mockData';

const ServiceDetailPage = () => {
  const { slug } = useParams();
  const service = servicesData.find(s => s.slug === slug);

  if (!service) {
    return (
      <div className="min-h-screen bg-gray-900 flex items-center justify-center">
        <div className="text-center">
          <h1 className="text-4xl font-bold text-white mb-4">Service Not Found</h1>
          <Link to="/" className="text-emerald-400 hover:text-emerald-300">
                Return to Home
              </Link>
            </div>
          </div>
        );
      }

  return (
    <div className="min-h-screen bg-gray-900">
      <Header />

      {/* Hero Section */}
      <section className="relative h-96 mt-20">
        <div className="absolute inset-0">
          <img
            src={service.image}
            alt={service.title}
            className="w-full h-full object-cover"
          />
          <div className="absolute inset-0 bg-gradient-to-r from-gray-900 via-gray-900/80 to-gray-900/40"></div>
        </div>
        
        <div className="relative h-full container mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
          <div>
            <Link
              to="/"
              className="inline-flex items-center text-emerald-400 hover:text-emerald-300 mb-4"
            >
              <ArrowLeft className="h-4 w-4 mr-2" />
              Back to Home
            </Link>
            <h1 className="text-5xl md:text-7xl font-bold text-white mb-4">
              {service.title}
            </h1>
            <p className="text-xl text-gray-300 max-w-2xl">
              {service.shortDescription}
            </p>
          </div>
        </div>
      </section>

      {/* Content Section */}
      <section className="py-20 bg-gray-800">
        <div className="container mx-auto px-4 sm:px-6 lg:px-8">
          <div className="max-w-4xl mx-auto">
            <h2 className="text-3xl font-bold text-white mb-6">About This Service</h2>
            <p className="text-xl text-gray-300 leading-relaxed mb-12">
              {service.fullDescription}
            </p>

            {/* Stats */}
            <div className="grid md:grid-cols-3 gap-6 mb-16">
              {Object.entries(service.stats).map(([key, value], index) => (
                <Card key={index} className="bg-gray-900 border-gray-700">
                  <CardContent className="p-6 text-center">
                    <div className="text-3xl font-bold text-emerald-400 mb-2">{value}</div>
                    <div className="text-gray-400 capitalize">{key.replace(/_/g, ' ')}</div>
                  </CardContent>
                </Card>
              ))}
            </div>

            {/* Features */}
            <h3 className="text-2xl font-bold text-white mb-8">Our Capabilities</h3>
            <div className="grid md:grid-cols-2 gap-6">
              {service.features.map((feature, index) => (
                <div
                  key={index}
                  className="flex items-start space-x-3 bg-gray-900 p-4 rounded-lg border border-gray-700"
                >
                  <div className="w-6 h-6 bg-emerald-600/20 rounded flex items-center justify-center flex-shrink-0 mt-1">
                    <CheckCircle2 className="h-4 w-4 text-emerald-400" />
                  </div>
                  <span className="text-gray-300">{feature}</span>
                </div>
              ))}
            </div>
          </div>
        </div>
      </section>

      {/* Other Services */}
      <section className="py-20 bg-gray-900">
        <div className="container mx-auto px-4 sm:px-6 lg:px-8">
          <h2 className="text-3xl font-bold text-white mb-12 text-center">Other Services</h2>
          <div className="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            {servicesData
              .filter(s => s.id !== service.id)
              .slice(0, 3)
              .map((otherService) => (
                <Link key={otherService.id} to={`/services/${otherService.slug}`}>
                  <Card className="bg-gray-800 border-gray-700 overflow-hidden group hover:border-emerald-600 transition-all h-full">
                    <div className="relative h-48 overflow-hidden">
                      <img
                        src={otherService.image}
                        alt={otherService.title}
                        className="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                      />
                      <div className="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/50 to-transparent"></div>
                    </div>
                    <CardContent className="p-6">
                      <h3 className="text-xl font-bold text-white mb-2">{otherService.title}</h3>
                      <p className="text-gray-400 text-sm">{otherService.shortDescription}</p>
                    </CardContent>
                  </Card>
                </Link>
              ))}
          </div>
        </div>
      </section>

      {/* CTA */}
      <section className="py-20 bg-gradient-to-r from-emerald-900 to-emerald-700">
        <div className="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
          <h2 className="text-4xl font-bold text-white mb-6">
            Interested in {service.title}?
          </h2>
          <p className="text-xl text-emerald-100 mb-8 max-w-2xl mx-auto">
            Contact us to discuss how we can help your business
          </p>
          <Link to="/contact">
            <button className="bg-white hover:bg-gray-100 text-emerald-900 px-8 py-4 text-lg font-semibold rounded-lg transition-all">
              Get In Touch
            </button>
          </Link>
        </div>
      </section>

      <Footer />
    </div>
  );
};

export default ServiceDetailPage;
